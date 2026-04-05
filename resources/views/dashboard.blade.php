<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Smart POS Dashboard</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Overview of sales, inventory health, and production-ready product alerts.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('pos.index') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition">
                        Open POS
                    </a>
                    <a href="{{ route('reports.sales') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Sales Report
                    </a>
                    <a href="{{ route('reports.inventory-audit') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Inventory Audit
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Today's Sales</p>
                    <h2 class="mt-2 text-3xl font-bold text-emerald-600">₱{{ number_format($todaySales, 2) }}</h2>
                    <p class="mt-2 text-xs text-slate-400">{{ now()->format('F d, Y') }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Today's Transactions</p>
                    <h2 class="mt-2 text-3xl font-bold text-blue-600">{{ $todayTransactions }}</h2>
                    <p class="mt-2 text-xs text-slate-400">Completed sales for today</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Today's Items Sold</p>
                    <h2 class="mt-2 text-3xl font-bold text-violet-600">{{ $todayItemsSold }}</h2>
                    <p class="mt-2 text-xs text-slate-400">Based on sale items quantity</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">This Month's Sales</p>
                    <h2 class="mt-2 text-3xl font-bold text-teal-600">₱{{ number_format($monthSales, 2) }}</h2>
                    <p class="mt-2 text-xs text-slate-400">{{ now()->format('F Y') }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Products</p>
                    <h2 class="mt-2 text-3xl font-bold text-amber-600">{{ $totalProducts }}</h2>
                    <p class="mt-2 text-xs text-slate-400">All products in the system</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Active Products</p>
                    <h2 class="mt-2 text-3xl font-bold text-cyan-600">{{ $activeProducts }}</h2>
                    <p class="mt-2 text-xs text-slate-400">Products available in POS</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Ingredient Alerts</h2>
                            <p class="text-sm text-slate-500">Based on each ingredient threshold level</p>
                        </div>
                        <a href="{{ route('ingredients.index') }}"
                           class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                            View Ingredients
                        </a>
                    </div>

                    @php
                        $totalIngredientAlerts = ($lowStockBadgeCount ?? 0) + ($criticalStockBadgeCount ?? 0);
                    @endphp

                    @if($totalIngredientAlerts > 0)
                        <div class="mb-4 inline-flex items-center rounded-full border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700">
                            {{ $totalIngredientAlerts }} ingredient alert{{ $totalIngredientAlerts > 1 ? 's' : '' }}
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach(($stockAlertItems ?? collect())->take(6) as $item)
                                <div class="rounded-2xl border p-4 {{ $item['status'] === 'critical' ? 'border-red-200 bg-red-50' : 'border-amber-200 bg-amber-50' }}">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="font-semibold text-slate-900">{{ $item['name'] }}</h3>
                                            <p class="mt-1 text-sm text-slate-500">
                                                Stock: {{ number_format($item['stock'], 3) }} / Threshold: {{ number_format($item['threshold'], 3) }}
                                            </p>
                                        </div>

                                        @if($item['status'] === 'critical')
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                                Critical
                                            </span>
                                        @else
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                                                Low
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-4">
                                        <a href="{{ route('stock-in.create', ['ingredient_id' => $item['id']]) }}"
                                           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                            Quick Stock-In
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="font-semibold text-emerald-700">No ingredient alerts right now.</p>
                            <p class="mt-1 text-sm text-emerald-600">All ingredients are above their configured thresholds.</p>
                        </div>
                    @endif
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Smart Product Alerts</h2>
                            <p class="text-sm text-slate-500">Shows whether each low-stock product can be produced now, only in a limited batch, or is blocked by ingredients.</p>
                        </div>
                        <a href="{{ route('products.index') }}"
                           class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                            View Products
                        </a>
                    </div>

                    @php
                        $totalProductAlerts = ($productLowStockBadgeCount ?? 0) + ($productOutOfStockBadgeCount ?? 0);
                    @endphp

                    @if($totalProductAlerts > 0)
                        <div class="mb-4 inline-flex items-center rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-700">
                            {{ $totalProductAlerts }} product alert{{ $totalProductAlerts > 1 ? 's' : '' }}
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach(($productAlertItems ?? collect())->take(6) as $item)
                                @php
                                    $isOut = ($item['status'] ?? '') === 'out';
                                    $currentStock = (int) ($item['stock_qty'] ?? 0);
                                    $maxPossible = (int) ($item['max_possible'] ?? 0);
                                    $suggestedQty = (int) ($item['suggested_qty'] ?? 0);
                                    $missingIngredients = collect($item['missing_ingredients'] ?? []);
                                    $productionStatus = $item['production_status'] ?? 'blocked';

                                    $productionBadgeClass = match ($productionStatus) {
                                        'can_produce' => 'bg-emerald-100 text-emerald-700',
                                        'limited' => 'bg-amber-100 text-amber-700',
                                        default => 'bg-red-100 text-red-700',
                                    };

                                    $productionLabel = match ($productionStatus) {
                                        'can_produce' => 'Can Produce',
                                        'limited' => 'Limited',
                                        default => 'Blocked',
                                    };

                                    $remarks = match ($productionStatus) {
                                        'can_produce' => 'Suggested production batch',
                                        'limited' => 'Limited stock production batch',
                                        default => 'Blocked production batch',
                                    };
                                @endphp

                                <div class="rounded-2xl border p-4 {{ $isOut ? 'border-red-200 bg-red-50' : 'border-amber-200 bg-amber-50' }}">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="font-semibold text-slate-900">{{ $item['name'] }}</h3>
                                            <p class="mt-1 text-sm text-slate-500">
                                                Stock: {{ $currentStock }} portion{{ $currentStock == 1 ? '' : 's' }}
                                            </p>
                                        </div>

                                        <div class="flex flex-col items-end gap-1">
                                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $isOut ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $isOut ? 'Out' : 'Low' }}
                                            </span>
                                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $productionBadgeClass }}">
                                                {{ $productionLabel }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-3 grid grid-cols-2 gap-3">
                                        <div class="rounded-xl border border-white/80 bg-white/80 px-3 py-2 text-sm">
                                            <p class="text-slate-500">Suggested batch</p>
                                            <p class="mt-1 font-semibold text-slate-900">{{ $suggestedQty }}</p>
                                        </div>

                                        <div class="rounded-xl border border-white/80 bg-white/80 px-3 py-2 text-sm">
                                            <p class="text-slate-500">Max possible now</p>
                                            <p class="mt-1 font-semibold text-slate-900">{{ $maxPossible }}</p>
                                        </div>
                                    </div>

                                    @if($missingIngredients->count() > 0)
                                        <div class="mt-3">
                                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-red-700">Missing</p>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                @foreach($missingIngredients->take(3) as $ingredientName)
                                                    <span class="inline-flex items-center rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-red-700 border border-red-200">
                                                        {{ $ingredientName }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if(Route::has('kitchen-production.create'))
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            @if($productionStatus !== 'blocked')
                                                <a href="{{ route('kitchen-production.create', ['product_id' => $item['id'], 'suggest_qty' => $suggestedQty, 'remarks' => $remarks]) }}"
                                                   class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-3 py-2 text-xs font-semibold text-white hover:bg-orange-700 transition">
                                                    {{ $productionStatus === 'limited' ? 'Produce Limited' : 'Produce Now' }}
                                                </a>
                                            @else
                                                <a href="{{ route('ingredients.index') }}"
                                                   class="inline-flex items-center justify-center rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700 transition">
                                                    Check Ingredients
                                                </a>
                                            @endif

                                            <a href="{{ route('products.index') }}"
                                               class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                                View Product
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="font-semibold text-emerald-700">No product alerts right now.</p>
                            <p class="mt-1 text-sm text-emerald-600">Finished product stock is healthy.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-slate-900">Last 7 Days Sales</h2>
                        <span class="text-xs font-medium text-slate-400">Daily revenue</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="sales7DayChart"></canvas>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-slate-900">Top 5 Products</h2>
                        <span class="text-xs font-medium text-slate-400">By quantity sold</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="topProductsDashboardChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <a href="{{ route('pos.index') }}"
                   class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <h3 class="text-lg font-semibold text-slate-900">Open POS</h3>
                    <p class="mt-2 text-sm text-slate-500">Go directly to the point of sale screen.</p>
                </a>

                <a href="{{ route('reports.sales') }}"
                   class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <h3 class="text-lg font-semibold text-slate-900">Sales Report</h3>
                    <p class="mt-2 text-sm text-slate-500">View charts, summaries, and export PDF reports.</p>
                </a>

                <a href="{{ route('reports.inventory-audit') }}"
                   class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <h3 class="text-lg font-semibold text-slate-900">Inventory Audit</h3>
                    <p class="mt-2 text-sm text-slate-500">Review inventory movement and stock health.</p>
                </a>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-slate-900">Recent Sales</h2>
                    <a href="{{ route('reports.sales') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                        View Full Report
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full overflow-hidden rounded-2xl border border-slate-200 text-sm">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Sale ID</th>
                                <th class="px-4 py-3 text-left font-semibold">Date</th>
                                <th class="px-4 py-3 text-left font-semibold">Total Amount</th>
                                <th class="px-4 py-3 text-left font-semibold">Payment Method</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($recentSales as $sale)
                                <tr class="bg-white">
                                    <td class="px-4 py-3 text-slate-700">{{ $sale->id }}</td>
                                    <td class="px-4 py-3 text-slate-700">
                                        {{ \Carbon\Carbon::parse($sale->sale_datetime)->format('M d, Y h:i A') }}
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        ₱{{ number_format($sale->total_amount, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $sale->payment_method ?? 'N/A' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-5 text-center text-slate-500">
                                        No recent sales found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const sales7DayLabels = @json($sales7DayLabels);
        const sales7DayData = @json($sales7DayData);
        const topProductLabels = @json($topProductLabels);
        const topProductData = @json($topProductData);

        const commonFontColor = '#475569';
        const commonGridColor = '#e2e8f0';

        const sales7DayCtx = document.getElementById('sales7DayChart');
        if (sales7DayCtx) {
            new Chart(sales7DayCtx, {
                type: 'bar',
                data: {
                    labels: sales7DayLabels,
                    datasets: [{
                        label: 'Sales',
                        data: sales7DayData,
                        borderWidth: 1,
                        borderRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: commonFontColor
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: commonFontColor
                            },
                            grid: {
                                color: commonGridColor
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: commonFontColor
                            },
                            grid: {
                                color: commonGridColor
                            }
                        }
                    }
                }
            });
        }

        const topProductsCtx = document.getElementById('topProductsDashboardChart');
        if (topProductsCtx) {
            new Chart(topProductsCtx, {
                type: 'doughnut',
                data: {
                    labels: topProductLabels,
                    datasets: [{
                        label: 'Qty Sold',
                        data: topProductData,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: commonFontColor
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>