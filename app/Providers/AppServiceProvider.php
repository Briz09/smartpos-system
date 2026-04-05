<?php

namespace App\Providers;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $lowStockBadgeCount = 0;
            $criticalStockBadgeCount = 0;
            $stockAlertItems = collect();

            $productLowStockBadgeCount = 0;
            $productOutOfStockBadgeCount = 0;
            $productAlertItems = collect();

            try {
                if (
                    Schema::hasTable('ingredients') &&
                    Schema::hasColumn('ingredients', 'threshold_level')
                ) {
                    $ingredientColumns = Schema::getColumnListing('ingredients');
                    $possibleIngredientStockColumns = ['current_stock', 'stock', 'quantity', 'qty'];

                    $ingredientStockColumn = collect($possibleIngredientStockColumns)
                        ->first(fn ($c) => in_array($c, $ingredientColumns));

                    if ($ingredientStockColumn) {
                        $ingredients = Ingredient::select(['id', 'name', 'threshold_level', $ingredientStockColumn])
                            ->orderBy('name')
                            ->get();

                        $lowStockBadgeCount = $ingredients->filter(function ($ingredient) use ($ingredientStockColumn) {
                            $stock = (float) $ingredient->{$ingredientStockColumn};
                            $threshold = (float) ($ingredient->threshold_level ?? 0);

                            if ($threshold <= 0) {
                                return false;
                            }

                            $criticalThreshold = max(1, $threshold / 2);

                            return $stock <= $threshold && $stock > $criticalThreshold;
                        })->count();

                        $criticalStockBadgeCount = $ingredients->filter(function ($ingredient) use ($ingredientStockColumn) {
                            $stock = (float) $ingredient->{$ingredientStockColumn};
                            $threshold = (float) ($ingredient->threshold_level ?? 0);

                            if ($threshold <= 0) {
                                return false;
                            }

                            $criticalThreshold = max(1, $threshold / 2);

                            return $stock <= $criticalThreshold;
                        })->count();

                        $stockAlertItems = $ingredients
                            ->filter(function ($ingredient) use ($ingredientStockColumn) {
                                $stock = (float) $ingredient->{$ingredientStockColumn};
                                $threshold = (float) ($ingredient->threshold_level ?? 0);

                                return $threshold > 0 && $stock <= $threshold;
                            })
                            ->map(function ($ingredient) use ($ingredientStockColumn) {
                                $stock = (float) $ingredient->{$ingredientStockColumn};
                                $threshold = (float) ($ingredient->threshold_level ?? 0);
                                $criticalThreshold = max(1, $threshold / 2);

                                return [
                                    'id' => $ingredient->id,
                                    'name' => $ingredient->name,
                                    'stock' => $stock,
                                    'threshold' => $threshold,
                                    'status' => $stock <= $criticalThreshold ? 'critical' : 'low',
                                ];
                            })
                            ->sortBy([
                                ['status', 'asc'],
                                ['stock', 'asc'],
                                ['name', 'asc'],
                            ])
                            ->values();
                    }
                }

                if (
                    Schema::hasTable('products') &&
                    Schema::hasColumn('products', 'stock_qty')
                ) {
                    $ingredientColumns = Schema::hasTable('ingredients')
                        ? Schema::getColumnListing('ingredients')
                        : [];

                    $possibleIngredientStockColumns = ['current_stock', 'stock', 'quantity', 'qty'];

                    $ingredientStockColumn = collect($possibleIngredientStockColumns)
                        ->first(fn ($c) => in_array($c, $ingredientColumns));

                    $products = Product::with(['recipes.ingredient'])
                        ->select(['id', 'name', 'category', 'stock_qty', 'is_active'])
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->get();

                    $productLowStockBadgeCount = $products->filter(function ($product) {
                        $stock = (int) ($product->stock_qty ?? 0);

                        return $stock > 0 && $stock <= 3;
                    })->count();

                    $productOutOfStockBadgeCount = $products->filter(function ($product) {
                        $stock = (int) ($product->stock_qty ?? 0);

                        return $stock <= 0;
                    })->count();

                    $productAlertItems = $products
                        ->filter(function ($product) {
                            return (int) ($product->stock_qty ?? 0) <= 3;
                        })
                        ->map(function ($product) use ($ingredientStockColumn) {
                            $stock = (int) ($product->stock_qty ?? 0);

                            $maxPossible = 0;
                            $missingIngredients = [];
                            $recipeCount = $product->recipes->count();

                            if ($ingredientStockColumn && $recipeCount > 0) {
                                $maxPossible = PHP_INT_MAX;

                                foreach ($product->recipes as $recipe) {
                                    $ingredient = $recipe->ingredient;
                                    $neededPerPortion = (float) ($recipe->qty_needed ?? 0);

                                    if (!$ingredient || $neededPerPortion <= 0) {
                                        continue;
                                    }

                                    $available = (float) ($ingredient->{$ingredientStockColumn} ?? 0);
                                    $possiblePortions = (int) floor($available / $neededPerPortion);

                                    $maxPossible = min($maxPossible, $possiblePortions);

                                    if ($possiblePortions <= 0) {
                                        $missingIngredients[] = $ingredient->name;
                                    }
                                }

                                if ($maxPossible === PHP_INT_MAX) {
                                    $maxPossible = 0;
                                }
                            }

                            $productionStatus = match (true) {
                                $recipeCount === 0 => 'blocked',
                                $maxPossible <= 0 => 'blocked',
                                $maxPossible < 5 => 'limited',
                                default => 'can_produce',
                            };

                            $suggestedQty = match (true) {
                                $maxPossible <= 0 => 0,
                                $maxPossible >= 8 => 8,
                                $maxPossible >= 5 => 5,
                                default => $maxPossible,
                            };

                            return [
                                'id' => $product->id,
                                'name' => $product->name,
                                'category' => $product->category,
                                'stock_qty' => $stock,
                                'status' => $stock <= 0 ? 'out' : 'low',
                                'production_status' => $productionStatus,
                                'max_possible' => $maxPossible,
                                'suggested_qty' => $suggestedQty,
                                'missing_ingredients' => array_values(array_unique($missingIngredients)),
                                'recipe_count' => $recipeCount,
                            ];
                        })
                        ->sortBy(function ($item) {
                            $priority = match ($item['status']) {
                                'out' => 0,
                                default => 1,
                            };

                            $productionPriority = match ($item['production_status']) {
                                'can_produce' => 0,
                                'limited' => 1,
                                'blocked' => 2,
                                default => 3,
                            };

                            return sprintf(
                                '%s-%s-%05d-%s',
                                $priority,
                                $productionPriority,
                                $item['stock_qty'],
                                $item['name']
                            );
                        })
                        ->values();
                }
            } catch (\Throwable $e) {
                $lowStockBadgeCount = 0;
                $criticalStockBadgeCount = 0;
                $stockAlertItems = collect();

                $productLowStockBadgeCount = 0;
                $productOutOfStockBadgeCount = 0;
                $productAlertItems = collect();
            }

            $view->with('lowStockBadgeCount', $lowStockBadgeCount);
            $view->with('criticalStockBadgeCount', $criticalStockBadgeCount);
            $view->with('stockAlertItems', $stockAlertItems);

            $view->with('productLowStockBadgeCount', $productLowStockBadgeCount);
            $view->with('productOutOfStockBadgeCount', $productOutOfStockBadgeCount);
            $view->with('productAlertItems', $productAlertItems);
        });
    }
}