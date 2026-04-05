<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\InventoryLog;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentController extends Controller
{
    public function create(Request $request)
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $selectedIngredientId = $request->get('ingredient_id');

        return view('inventory-adjustment.create', compact('ingredients', 'selectedIngredientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'adjustment_type' => ['required', 'in:add,deduct,set'],
            'qty' => ['required', 'numeric', 'min:0.001'],
            'remarks' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::findOrFail($validated['ingredient_id']);
            $qty = (float) $validated['qty'];
            $oldStock = (float) $ingredient->current_stock;

            if ($validated['adjustment_type'] === 'add') {
                $ingredient->current_stock = $oldStock + $qty;
                $logQty = $qty;
                $movementType = 'ADJUST';
            } elseif ($validated['adjustment_type'] === 'deduct') {
                if ($oldStock < $qty) {
                    throw new \Exception("Cannot deduct more than current stock for {$ingredient->name}.");
                }

                $ingredient->current_stock = $oldStock - $qty;
                $logQty = $qty;
                $movementType = 'ADJUST';
            } else { // set
                $ingredient->current_stock = $qty;
                $logQty = abs($qty - $oldStock);
                $movementType = 'ADJUST';
            }

            $newStock = (float) $ingredient->current_stock;
            $ingredient->save();

            InventoryLog::create([
                'ingredient_id' => $ingredient->id,
                'ingredient_name' => $ingredient->name,
                'user_id' => Auth::id(),
                'movement_type' => $movementType,
                'qty' => $logQty,
                'reference_type' => 'ADJUSTMENT',
                'reference_id' => null,
                'remarks' => $validated['remarks'],
            ]);

            if (class_exists(ActivityLogger::class)) {
                ActivityLogger::log(
                    'inventory_adjustment',
                    'create',
                    'Adjusted inventory for ingredient: ' . $ingredient->name,
                    [
                        'ingredient_id' => $ingredient->id,
                        'ingredient_name' => $ingredient->name,
                        'adjustment_type' => $validated['adjustment_type'],
                        'qty' => $qty,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'remarks' => $validated['remarks'],
                    ],
                    Auth::id()
                );
            }
        });

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Inventory adjusted successfully.');
    }
}