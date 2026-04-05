<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\InventoryLog;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IngredientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $ingredients = Ingredient::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('unit', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('ingredients.index', compact('ingredients', 'search'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ingredients,name'],
            'unit' => ['required', 'in:g,ml,pcs'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'threshold_level' => ['required', 'numeric', 'min:0'],
        ]);

        DB::beginTransaction();

        try {
            $ingredient = Ingredient::create($validated);

            DB::commit();

            $this->logActivity(
                $request,
                'Ingredients',
                'Create',
                'Created ingredient: ' . $ingredient->name,
                [
                    'ingredient_id' => $ingredient->id,
                    'name' => $ingredient->name,
                    'unit' => $ingredient->unit,
                    'current_stock' => $ingredient->current_stock,
                    'threshold_level' => $ingredient->threshold_level,
                ]
            );

            if ((float) $ingredient->current_stock > 0) {
                $this->logInventory(
                    $ingredient->id,
                    $ingredient->name,
                    Auth::id(),
                    'IN',
                    (float) $ingredient->current_stock,
                    'create',
                    $ingredient->id,
                    'Initial stock upon ingredient creation'
                );
            }

            return redirect()
                ->route('ingredients.index')
                ->with('success', 'Ingredient added successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to add ingredient: ' . $e->getMessage());
        }
    }

    public function edit(Ingredient $ingredient)
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ingredients,name,' . $ingredient->id],
            'unit' => ['required', 'in:g,ml,pcs'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'threshold_level' => ['required', 'numeric', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $oldStock = (float) $ingredient->current_stock;
        $newStockInput = (float) $request->current_stock;

        // Require reason only if stock is actually changing
        if ($oldStock !== $newStockInput) {
            $request->validate([
                'reason' => ['required', 'string', 'max:255'],
            ], [
                'reason.required' => 'Reason for stock adjustment is required when changing stock.',
            ]);
        }

        DB::beginTransaction();

        try {
            $before = [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->unit,
                'current_stock' => (float) $ingredient->current_stock,
                'threshold_level' => (float) $ingredient->threshold_level,
            ];

            $oldName = $ingredient->name;

            $ingredient->update([
                'name' => $validated['name'],
                'unit' => $validated['unit'],
                'current_stock' => $validated['current_stock'],
                'threshold_level' => $validated['threshold_level'],
            ]);

            $ingredient->refresh();

            $after = [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->unit,
                'current_stock' => (float) $ingredient->current_stock,
                'threshold_level' => (float) $ingredient->threshold_level,
            ];

            $newStock = (float) $ingredient->current_stock;

            DB::commit();

            $this->logActivity(
                $request,
                'Ingredients',
                'Update',
                'Updated ingredient: ' . $ingredient->name,
                [
                    'before' => $before,
                    'after' => $after,
                    'reason' => $request->reason,
                ]
            );

            if ($oldStock !== $newStock) {
                $difference = $newStock - $oldStock;

                $this->logInventory(
                    $ingredient->id,
                    $ingredient->name,
                    Auth::id(),
                    $difference > 0 ? 'IN' : 'OUT',
                    abs($difference),
                    'edit',
                    $ingredient->id,
                    'Stock adjusted through ingredient edit from ' . $oldStock . ' to ' . $newStock . ' | Reason: ' . $request->reason
                );
            }

            if ($oldName !== $ingredient->name) {
                InventoryLog::where('ingredient_id', $ingredient->id)
                    ->where(function ($query) use ($oldName) {
                        $query->whereNull('ingredient_name')
                              ->orWhere('ingredient_name', $oldName);
                    })
                    ->update(['ingredient_name' => $ingredient->name]);
            }

            return redirect()
                ->route('ingredients.index')
                ->with('success', 'Ingredient updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to update ingredient: ' . $e->getMessage());
        }
    }

    public function destroy(Ingredient $ingredient)
    {
        DB::beginTransaction();

        try {
            $before = [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->unit,
                'current_stock' => (float) $ingredient->current_stock,
                'threshold_level' => (float) $ingredient->threshold_level,
            ];

            $oldStock = (float) $ingredient->current_stock;
            $ingredientId = $ingredient->id;
            $ingredientName = $ingredient->name;

            $ingredient->delete();

            DB::commit();

            $this->logActivity(
                request(),
                'Ingredients',
                'Delete',
                'Deleted ingredient: ' . $ingredientName,
                [
                    'deleted_record' => $before,
                ]
            );

            if ($oldStock > 0) {
                $this->logInventory(
                    $ingredientId,
                    $ingredientName,
                    Auth::id(),
                    'OUT',
                    $oldStock,
                    'delete',
                    $ingredientId,
                    'Ingredient deleted with remaining stock'
                );
            }

            return redirect()
                ->route('ingredients.index')
                ->with('success', 'Ingredient deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Failed to delete ingredient: ' . $e->getMessage());
        }
    }

    private function logActivity(Request $request, $module, $action, $description, $metadata = [])
    {
        try {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'module' => $module,
                'action' => $action,
                'description' => $description,
                'metadata' => $metadata,
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Activity log failed', [
                'message' => $e->getMessage(),
                'module' => $module,
                'action' => $action,
            ]);
        }
    }

    private function logInventory($ingredientId, $ingredientName, $userId, $movementType, $qty, $referenceType, $referenceId, $remarks = null)
    {
        try {
            InventoryLog::create([
                'ingredient_id' => $ingredientId,
                'ingredient_name' => $ingredientName,
                'user_id' => $userId,
                'movement_type' => $movementType,
                'qty' => $qty,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'remarks' => $remarks,
            ]);
        } catch (\Throwable $e) {
            Log::error('Inventory log failed', [
                'message' => $e->getMessage(),
                'ingredient_id' => $ingredientId,
                'ingredient_name' => $ingredientName,
                'user_id' => $userId,
                'movement_type' => $movementType,
                'qty' => $qty,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'remarks' => $remarks,
            ]);
        }
    }
}