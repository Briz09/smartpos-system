<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\InventoryLog;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class StockInController extends Controller
{
    public function create(Request $request)
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $selectedIngredientId = $request->get('ingredient_id');

        return view('stock-in.create', compact('ingredients', 'selectedIngredientId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'qty' => ['required', 'numeric', 'min:0.01'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $ingredient = Ingredient::findOrFail($request->ingredient_id);

        $columns = Schema::getColumnListing('ingredients');
        $possible = ['current_stock', 'stock', 'quantity', 'qty'];
        $stockColumn = collect($possible)->first(fn ($c) => in_array($c, $columns));

        if (!$stockColumn) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['ingredient_id' => 'No recognized stock column found in ingredients table.']);
        }

        $oldStock = (float) $ingredient->{$stockColumn};
        $newStock = $oldStock + (float) $request->qty;

        $ingredient->{$stockColumn} = $newStock;
        $ingredient->save();

        InventoryLog::create([
            'ingredient_id' => $ingredient->id,
            'ingredient_name' => $ingredient->name,
            'user_id' => Auth::id(),
            'movement_type' => 'IN',
            'qty' => $request->qty,
            'reference_type' => 'STOCKIN',
            'reference_id' => null,
            'remarks' => $request->remarks ?: 'Manual stock in',
        ]);

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::log(
                'stock_in',
                'create',
                'Stocked in ingredient: ' . $ingredient->name,
                [
                    'ingredient_id' => $ingredient->id,
                    'ingredient_name' => $ingredient->name,
                    'qty_added' => (float) $request->qty,
                    'old_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'remarks' => $request->remarks,
                ],
                Auth::id()
            );
        }

        return redirect()
            ->route('stock-in.create', ['ingredient_id' => $ingredient->id])
            ->with('success', 'Stock in recorded successfully.');
    }
}