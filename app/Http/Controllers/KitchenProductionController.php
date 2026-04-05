<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Recipe;
use App\Models\InventoryLog;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class KitchenProductionController extends Controller
{
    public function create(Request $request)
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedProductId = $request->get('product_id');

        $productionInsights = null;

        if ($selectedProductId) {
            $product = Product::find($selectedProductId);

            if ($product) {
                $productionInsights = $this->buildProductionInsights($product);
            }
        }

        return view('kitchen-production.create', compact(
            'products',
            'selectedProductId',
            'productionInsights'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'remarks' => ['required', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $portionQty = (int) $validated['qty'];

        $insights = $this->buildProductionInsights($product);
        $maxPossible = (int) ($insights['max_possible'] ?? 0);

        if (($insights['recipe_count'] ?? 0) === 0) {
            throw ValidationException::withMessages([
                'product_id' => "No recipe found for {$product->name}.",
            ]);
        }

        if ($maxPossible <= 0) {
            $blockedIngredients = collect($insights['missing'] ?? [])->implode(', ');

            throw ValidationException::withMessages([
                'qty' => $blockedIngredients !== ''
                    ? "Production is blocked. Insufficient ingredients: {$blockedIngredients}."
                    : "Production is blocked because ingredients are insufficient.",
            ]);
        }

        if ($portionQty > $maxPossible) {
            throw ValidationException::withMessages([
                'qty' => "Only {$maxPossible} portion(s) can be produced right now for {$product->name}.",
            ]);
        }

        DB::transaction(function () use ($validated, $product, $portionQty) {
            $recipes = Recipe::with('ingredient')
                ->where('product_id', $product->id)
                ->get();

            $stockColumn = $this->getIngredientStockColumn();

            foreach ($recipes as $recipe) {
                $ingredient = $recipe->ingredient;

                if (!$ingredient) {
                    throw ValidationException::withMessages([
                        'product_id' => "A recipe ingredient is missing for {$product->name}.",
                    ]);
                }

                $requiredQty = (float) $recipe->qty_needed * $portionQty;
                $availableQty = (float) $ingredient->{$stockColumn};

                if ($availableQty < $requiredQty) {
                    throw ValidationException::withMessages([
                        'qty' => "Not enough stock for {$ingredient->name}. Required: {$requiredQty}, Available: {$availableQty}.",
                    ]);
                }
            }

            foreach ($recipes as $recipe) {
                $ingredient = $recipe->ingredient;
                $requiredQty = (float) $recipe->qty_needed * $portionQty;
                $oldStock = (float) $ingredient->{$stockColumn};

                $ingredient->{$stockColumn} = $oldStock - $requiredQty;
                $ingredient->save();

                $newStock = (float) $ingredient->{$stockColumn};

                InventoryLog::create([
                    'ingredient_id' => $ingredient->id,
                    'ingredient_name' => $ingredient->name,
                    'user_id' => Auth::id(),
                    'movement_type' => 'OUT',
                    'qty' => $requiredQty,
                    'reference_type' => 'PRODUCTION',
                    'reference_id' => $product->id,
                    'remarks' => "Kitchen production for {$product->name} ({$portionQty} portion(s)) | Stock: {$oldStock} → {$newStock} | {$validated['remarks']}",
                ]);
            }

            $oldProductStock = (int) $product->stock_qty;
            $product->stock_qty = $oldProductStock + $portionQty;
            $product->save();

            if (class_exists(ActivityLogger::class)) {
                ActivityLogger::log(
                    'kitchen_production',
                    'create',
                    'Produced product: ' . $product->name,
                    [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'produced_portions' => $portionQty,
                        'old_product_stock' => $oldProductStock,
                        'new_product_stock' => $product->stock_qty,
                        'max_possible_at_time' => $maxPossible ?? null,
                        'remarks' => $validated['remarks'],
                    ],
                    Auth::id()
                );
            }
        });

        return redirect()
            ->route('kitchen-production.create', ['product_id' => $validated['product_id']])
            ->with('success', 'Kitchen production recorded successfully.');
    }

    private function buildProductionInsights(Product $product): array
    {
        $recipes = Recipe::with('ingredient')
            ->where('product_id', $product->id)
            ->get();

        $stockColumn = $this->getIngredientStockColumn();

        $maxPossible = PHP_INT_MAX;
        $missing = [];
        $details = [];

        foreach ($recipes as $recipe) {
            $ingredient = $recipe->ingredient;

            if (!$ingredient) {
                continue;
            }

            $available = (float) $ingredient->{$stockColumn};
            $neededPerPortion = (float) $recipe->qty_needed;

            if ($neededPerPortion <= 0) {
                continue;
            }

            $possiblePortions = (int) floor($available / $neededPerPortion);

            $maxPossible = min($maxPossible, $possiblePortions);

            if ($possiblePortions <= 0) {
                $missing[] = $ingredient->name;
            }

            $details[] = [
                'ingredient' => $ingredient->name,
                'available' => $available,
                'needed_per_portion' => $neededPerPortion,
                'max_possible' => $possiblePortions,
            ];
        }

        if ($maxPossible === PHP_INT_MAX) {
            $maxPossible = 0;
        }

        $status = match (true) {
            $maxPossible <= 0 => 'blocked',
            $maxPossible < 5 => 'limited',
            default => 'ok',
        };

        return [
            'max_possible' => $maxPossible,
            'status' => $status,
            'missing' => $missing,
            'details' => $details,
            'product_name' => $product->name,
            'recipe_count' => $recipes->count(),
        ];
    }

    private function getIngredientStockColumn(): string
    {
        $columns = Schema::getColumnListing('ingredients');
        $possible = ['current_stock', 'stock', 'quantity', 'qty'];

        $stockColumn = collect($possible)->first(fn ($column) => in_array($column, $columns));

        if (!$stockColumn) {
            throw ValidationException::withMessages([
                'product_id' => 'No recognized stock column found in ingredients table.',
            ]);
        }

        return $stockColumn;
    }
}