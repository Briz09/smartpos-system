<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index(Product $product)
    {
        $product->load(['recipes.ingredient']);

        $ingredients = Ingredient::orderBy('name')->get();

        return view('recipes.index', compact('product', 'ingredients'));
    }

    public function store(RecipeRequest $request, Product $product)
    {
        // Prevent duplicates (extra safe even though DB has unique constraint)
        $exists = Recipe::where('product_id', $product->id)
            ->where('ingredient_id', $request->ingredient_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Ingredient already added to this product.');
        }

        Recipe::create([
            'product_id' => $product->id,
            'ingredient_id' => $request->ingredient_id,
            'qty_needed' => $request->qty_needed,
        ]);

        return back()->with('success', 'Recipe item added.');
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return back()->with('success', 'Recipe item removed.');
    }
}
