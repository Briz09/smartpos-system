<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Ingredient;
use App\Models\Recipe;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\InventoryLogController;
use App\Http\Controllers\ProductAdjustmentController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\InventoryAuditReportController;
use App\Http\Controllers\KitchenProductionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CashierAccountController;
use App\Http\Controllers\ChefAccountController;
use App\Http\Controllers\ActivityLogController;

Route::pattern('cashier', '[0-9]+');
Route::pattern('chef', '[0-9]+');
Route::pattern('ingredient', '[0-9]+');
Route::pattern('product', '[0-9]+');
Route::pattern('sale', '[0-9]+');
Route::pattern('recipe', '[0-9]+');

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('dashboard'),
            'cashier' => redirect()->route('pos.index'),
            'chef' => redirect()->route('chef.dashboard'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
})->middleware('prevent-back-history');

Route::get('/dashboard', function () {
    $todayStart = now()->startOfDay();
    $todayEnd = now()->endOfDay();

    $monthStart = now()->startOfMonth();
    $monthEnd = now()->endOfMonth();

    $todaySales = Sale::whereBetween('sale_datetime', [$todayStart, $todayEnd])->sum('total_amount');
    $todayTransactions = Sale::whereBetween('sale_datetime', [$todayStart, $todayEnd])->count();

    $todayItemsSold = SaleItem::whereHas('sale', function ($q) use ($todayStart, $todayEnd) {
        $q->whereBetween('sale_datetime', [$todayStart, $todayEnd]);
    })->sum('qty');

    $monthSales = Sale::whereBetween('sale_datetime', [$monthStart, $monthEnd])->sum('total_amount');

    $totalProducts = Product::count();
    $activeProducts = Product::where('is_active', true)->count();

    $recentSales = Sale::latest('sale_datetime')->take(5)->get();

    $sales7 = Sale::select(
        DB::raw('DATE(sale_datetime) as d'),
        DB::raw('SUM(total_amount) as total')
    )
        ->whereBetween('sale_datetime', [now()->subDays(6), now()])
        ->groupBy('d')
        ->pluck('total', 'd');

    $sales7DayLabels = [];
    $sales7DayData = [];

    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i)->format('Y-m-d');
        $sales7DayLabels[] = Carbon::parse($date)->format('M d');
        $sales7DayData[] = (float) ($sales7[$date] ?? 0);
    }

    $topProducts = SaleItem::select(
        'product_id',
        DB::raw('SUM(qty) as total_qty')
    )
        ->groupBy('product_id')
        ->orderByDesc('total_qty')
        ->with('product')
        ->take(5)
        ->get();

    $topProductLabels = $topProducts->map(fn ($item) => $item->product->name ?? 'Unknown');
    $topProductData = $topProducts->pluck('total_qty');

    $columns = Schema::getColumnListing('ingredients');
    $possible = ['current_stock', 'stock', 'quantity', 'qty'];

    $ingredientStockColumn = collect($possible)->first(fn ($c) => in_array($c, $columns));

    if ($ingredientStockColumn) {
        $allIngredients = Ingredient::orderBy('name')->get();

        $lowStockIngredients = $allIngredients->filter(function ($ingredient) use ($ingredientStockColumn) {
            $stock = (float) $ingredient->{$ingredientStockColumn};
            $threshold = (float) ($ingredient->threshold_level ?? 0);

            return $threshold > 0 && $stock <= $threshold;
        })->values();

        $criticalStockIngredients = $allIngredients->filter(function ($ingredient) use ($ingredientStockColumn) {
            $stock = (float) $ingredient->{$ingredientStockColumn};
            $threshold = (float) ($ingredient->threshold_level ?? 0);

            if ($threshold <= 0) {
                return false;
            }

            $criticalThreshold = max(1, $threshold / 2);

            return $stock <= $criticalThreshold;
        })->values();

        $lowStockCount = $lowStockIngredients->count();
        $criticalStockCount = $criticalStockIngredients->count();
    } else {
        $allIngredients = collect();
        $lowStockIngredients = collect();
        $criticalStockIngredients = collect();
        $lowStockCount = 0;
        $criticalStockCount = 0;
    }

    return view('dashboard', compact(
        'todaySales',
        'todayTransactions',
        'todayItemsSold',
        'monthSales',
        'totalProducts',
        'activeProducts',
        'recentSales',
        'sales7DayLabels',
        'sales7DayData',
        'topProductLabels',
        'topProductData',
        'ingredientStockColumn',
        'allIngredients',
        'lowStockIngredients',
        'criticalStockIngredients',
        'lowStockCount',
        'criticalStockCount'
    ));
})->middleware(['auth', 'verified', 'role:admin', 'prevent-back-history'])->name('dashboard');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('chef')->middleware(['role:chef'])->group(function () {
        Route::get('/dashboard', function () {
            $ingredients = Ingredient::orderBy('name')->get();

            $totalIngredients = $ingredients->count();

            $columns = Schema::getColumnListing('ingredients');
            $possible = ['current_stock', 'stock', 'quantity', 'qty'];
            $col = collect($possible)->first(fn ($c) => in_array($c, $columns));

            $lowStock = $col
                ? $ingredients->filter(function ($item) use ($col) {
                    $stock = (float) $item->{$col};
                    $threshold = (float) ($item->threshold_level ?? 0);

                    return $threshold > 0 && $stock <= $threshold;
                })->values()
                : collect();

            $criticalStock = $col
                ? $ingredients->filter(function ($item) use ($col) {
                    $stock = (float) $item->{$col};
                    $threshold = (float) ($item->threshold_level ?? 0);

                    if ($threshold <= 0) {
                        return false;
                    }

                    $criticalThreshold = max(1, $threshold / 2);

                    return $stock <= $criticalThreshold;
                })->values()
                : collect();

            $allIngredients = $ingredients->values();
            $chartLabels = $allIngredients->pluck('name')->values();
            $chartData = $col
                ? $allIngredients->map(fn ($item) => (float) $item->{$col})->values()
                : collect();

            return view('chef.dashboard', compact(
                'totalIngredients',
                'lowStock',
                'criticalStock',
                'chartLabels',
                'chartData',
                'allIngredients',
                'col'
            ));
        })->name('chef.dashboard');
    });

    Route::middleware(['role:admin,cashier'])->group(function () {
        Route::get('/pos', function () {
            $products = Product::where('is_active', true)->orderBy('name')->get();

            $productStockMeta = [];

            foreach ($products as $product) {
                $stockQty = (int) ($product->stock_qty ?? 0);

                if ($stockQty <= 0) {
                    $productStockMeta[$product->id] = [
                        'status' => 'out',
                        'max_qty' => 0,
                        'message' => 'Out of stock',
                    ];
                } elseif ($stockQty <= 3) {
                    $productStockMeta[$product->id] = [
                        'status' => 'low',
                        'max_qty' => $stockQty,
                        'message' => 'Low stock',
                    ];
                } else {
                    $productStockMeta[$product->id] = [
                        'status' => 'available',
                        'max_qty' => $stockQty,
                        'message' => 'Available',
                    ];
                }
            }

            return view('pos.index', compact('products', 'productStockMeta'));
        })->name('pos.index');

        Route::post('/pos/checkout', [SalesController::class, 'store'])->name('pos.checkout');
        Route::get('/receipts/{sale}', [ReceiptController::class, 'show'])->name('receipts.show');
        Route::get('/reports/sales/{sale}', [ReportController::class, 'showSale'])->name('reports.sales.show');
    });

    Route::middleware(['role:admin,chef'])->group(function () {
        Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');

        Route::get('/stock-in', [StockInController::class, 'create'])->name('stock-in.create');
        Route::post('/stock-in', [StockInController::class, 'store'])->name('stock-in.store');

        Route::get('/inventory-adjustment', [InventoryAdjustmentController::class, 'create'])->name('inventory-adjustment.create');
        Route::post('/inventory-adjustment', [InventoryAdjustmentController::class, 'store'])->name('inventory-adjustment.store');

        Route::get('/kitchen-production', [KitchenProductionController::class, 'create'])->name('kitchen-production.create');
        Route::post('/kitchen-production', [KitchenProductionController::class, 'store'])->name('kitchen-production.store');
        Route::get('/kitchen-production-history', [InventoryLogController::class, 'productionHistory'])->name('kitchen-production.history');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('products', ProductController::class);

        Route::get('/product-adjustment', [ProductAdjustmentController::class, 'create'])->name('product-adjustment.create');
        Route::post('/product-adjustment', [ProductAdjustmentController::class, 'store'])->name('product-adjustment.store');
        Route::get('/product-adjustment-history', [ProductAdjustmentController::class, 'history'])->name('product-adjustment.history');
        Route::get('/product-adjustment-export/csv', [ProductAdjustmentController::class, 'exportCsv'])->name('product-adjustment.export.csv');

        Route::get('/ingredients/create', [IngredientController::class, 'create'])->name('ingredients.create');
        Route::post('/ingredients', [IngredientController::class, 'store'])->name('ingredients.store');
        Route::get('/ingredients/{ingredient}/edit', [IngredientController::class, 'edit'])->name('ingredients.edit');
        Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update'])->name('ingredients.update');
        Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy'])->name('ingredients.destroy');

        Route::get('/products/{product}/recipes', [RecipeController::class, 'index'])->name('recipes.index');
        Route::post('/products/{product}/recipes', [RecipeController::class, 'store'])->name('recipes.store');
        Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');

        Route::get('/inventory-logs', [InventoryLogController::class, 'index'])->name('inventory-logs.index');
        Route::get('/inventory-logs/export/csv', [InventoryLogController::class, 'exportCsv'])->name('inventory-logs.export.csv');

        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/sales/pdf', [ReportController::class, 'exportSalesPdf'])->name('reports.sales.pdf');
        Route::get('/reports/inventory-audit', [InventoryAuditReportController::class, 'index'])->name('reports.inventory-audit');

        Route::get('/cashiers', [CashierAccountController::class, 'index'])->name('cashiers.index');
        Route::get('/cashiers/create', [CashierAccountController::class, 'create'])->name('cashiers.create');
        Route::post('/cashiers', [CashierAccountController::class, 'store'])->name('cashiers.store');
        Route::get('/cashiers/{cashier}/edit', [CashierAccountController::class, 'edit'])->name('cashiers.edit');
        Route::put('/cashiers/{cashier}', [CashierAccountController::class, 'update'])->name('cashiers.update');
        Route::patch('/cashiers/{cashier}/toggle-status', [CashierAccountController::class, 'toggleStatus'])->name('cashiers.toggle-status');
        Route::delete('/cashiers/{cashier}', [CashierAccountController::class, 'destroy'])->name('cashiers.destroy');

        Route::get('/chefs', [ChefAccountController::class, 'index'])->name('chefs.index');
        Route::get('/chefs/create', [ChefAccountController::class, 'create'])->name('chefs.create');
        Route::post('/chefs', [ChefAccountController::class, 'store'])->name('chefs.store');
        Route::get('/chefs/{chef}/edit', [ChefAccountController::class, 'edit'])->name('chefs.edit');
        Route::put('/chefs/{chef}', [ChefAccountController::class, 'update'])->name('chefs.update');
        Route::patch('/chefs/{chef}/toggle-status', [ChefAccountController::class, 'toggleStatus'])->name('chefs.toggle-status');
        Route::delete('/chefs/{chef}', [ChefAccountController::class, 'destroy'])->name('chefs.destroy');

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/export/csv', [ActivityLogController::class, 'exportCsv'])->name('activity-logs.export.csv');
    });
});

require __DIR__.'/auth.php';