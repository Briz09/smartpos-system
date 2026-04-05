<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            @php
                $productAlertCollection = collect($productAlertItems ?? []);
                $prioritizedProductAlerts = $productAlertCollection
                    ->sortBy(function ($item) {
                        $stockPriority = ($item['status'] ?? '') === 'out' ? 0 : 1;
                        $productionPriority = match ($item['production_status'] ?? '') {
                            'can_produce' => 0,
                            'limited' => 1,
                            'blocked' => 2,
                            default => 3,
                        };

                        return "{$stockPriority}{$productionPriority}";
                    })
                    ->values();

                $produceNowItems = $prioritizedProductAlerts->take(8);
                $outCount = $productAlertCollection->where('status', 'out')->count();
                $lowCount = $productAlertCollection->where('status', 'low')->count();
                $blockedCount = $productAlertCollection->where('production_status', 'blocked')->count();
                $limitedCount = $productAlertCollection->where('production_status', 'limited')->count();
                $canProduceCount = $productAlertCollection->where('production_status', 'can_produce')->count();
                $ingredientAlertCount = $lowStock->count();
                $kitchenNeedsAttention = ($ingredientAlertCount + $outCount + $lowCount) > 0;
            @endphp

            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">
                        Chef Panel
                    </div>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Chef Dashboard</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Review kitchen alerts, restock ingredients, and produce finished products faster.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="{{ route('ingredients.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        View Ingredients
                    </a>

                    <a href="{{ route('stock-in.create') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                        Stock In
                    </a>

                    @if(Route::has('kitchen-production.create'))
                        <a href="{{ route('kitchen-production.create') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 transition">
                            Open Production
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-4">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Ingredients</p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ $totalIngredients }}</h2>
                    <p class="mt-1 text-xs text-slate-400">Tracked kitchen items</p>
                </div>

                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-amber-700">Ingredient Low</p>
                    <h2 class="mt-2 text-3xl font-bold text-amber-800">{{ $lowStock->count() }}</h2>
                    <p class="mt-1 text-xs text-amber-700">Near threshold</p>
                </div>

                <div class="rounded-3xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-red-700">Ingredient Critical</p>
                    <h2 class="mt-2 text-3xl font-bold text-red-800">{{ $criticalStock->count() }}</h2>
                    <p class="mt-1 text-xs text-red-700">Needs immediate restock</p>
                </div>

                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-emerald-700">Can Produce</p>
                    <h2 class="mt-2 text-3xl font-bold text-emerald-800">{{ $canProduceCount }}</h2>
                    <p class="mt-1 text-xs text-emerald-700">Enough stock for batch</p>
                </div>

                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-amber-700">Limited</p>
                    <h2 class="mt-2 text-3xl font-bold text-amber-800">{{ $limitedCount }}</h2>
                    <p class="mt-1 text-xs text-amber-700">Small batch only</p>
                </div>

                <div class="rounded-3xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-red-700">Blocked</p>
                    <h2 class="mt-2 text-3xl font-bold text-red-800">{{ $blockedCount }}</h2>
                    <p class="mt-1 text-xs text-red-700">Missing ingredients</p>
                </div>
            </div>

            @if($kitchenNeedsAttention)
                <div class="rounded-3xl border border-orange-200 bg-orange-50 p-5 shadow-sm">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-orange-900">Recommended kitchen workflow</h2>
                            <p class="mt-1 text-sm text-orange-700">
                                1) Restock critical ingredients first, 2) produce out-of-stock items that can be made now, 3) handle limited items before rush hours.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @if($criticalStock->count() > 0)
                                <a href="{{ route('stock-in.create') }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                                    Restock Critical Items
                                </a>
                            @endif

                            @if(Route::has('kitchen-production.create') && $produceNowItems->count() > 0)
                                <a href="{{ route('kitchen-production.create') }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 transition">
                                    Start Production
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
                <div class="xl:col-span-3 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Smart Product Alerts</h2>
                            <p class="text-sm text-slate-500">Each alert shows if the product can be produced now, only in a limited batch, or is fully blocked.</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            {{ $produceNowItems->count() }} item{{ $produceNowItems->count() === 1 ? '' : 's' }}
                        </span>
                    </div>

                    @if($produceNowItems->count() > 0)
                        <div class="space-y-4">
                            @foreach($produceNowItems as $index => $item)
                                @php
                                    $isOut = ($item['status'] ?? '') === 'out';
                                    $currentStock = (int) ($item['stock_qty'] ?? 0);
                                    $maxPossible = (int) ($item['max_possible'] ?? 0);
                                    $suggestedQty = (int) ($item['suggested_qty'] ?? 0);
                                    $missingIngredients = collect($item['missing_ingredients'] ?? []);

                                    $productionStatus = $item['production_status'] ?? 'blocked';

                                    $priorityCardClass = match ($productionStatus) {
                                        'can_produce' => $isOut ? 'border-red-200 bg-red-50' : 'border-emerald-200 bg-emerald-50',
                                        'limited' => 'border-amber-200 bg-amber-50',
                                        default => 'border-red-200 bg-red-50',
                                    };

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

                                    $stockBadgeClass = $isOut ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700';
                                    $stockLabel = $isOut ? 'Out of Stock' : 'Low Stock';

                                    $buttonClass = match ($productionStatus) {
                                        'can_produce' => 'bg-emerald-600 hover:bg-emerald-700',
                                        'limited' => 'bg-orange-600 hover:bg-orange-700',
                                        default => 'bg-slate-400 cursor-not-allowed',
                                    };

                                    $remarks = match ($productionStatus) {
                                        'can_produce' => 'Suggested production batch',
                                        'limited' => 'Limited stock production batch',
                                        default => 'Blocked production batch',
                                    };
                                @endphp

                                <div class="rounded-3xl border {{ $priorityCardClass }} p-4">
                                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center rounded-full border border-white bg-white/80 px-2.5 py-1 text-xs font-bold text-slate-700">
                                                    Priority {{ $index + 1 }}
                                                </span>

                                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $stockBadgeClass }}">
                                                    {{ $stockLabel }}
                                                </span>

                                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $productionBadgeClass }}">
                                                    {{ $productionLabel }}
                                                </span>
                                            </div>

                                            <h3 class="mt-3 text-lg font-semibold text-slate-900">
                                                {{ $item['name'] }}
                                            </h3>

                                            <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                                                <div class="rounded-2xl border border-white/80 bg-white/80 px-3 py-2">
                                                    <p class="text-slate-500">Current stock</p>
                                                    <p class="mt-1 font-semibold text-slate-900">
                                                        {{ $currentStock }} portion{{ $currentStock == 1 ? '' : 's' }}
                                                    </p>
                                                </div>

                                                <div class="rounded-2xl border border-white/80 bg-white/80 px-3 py-2">
                                                    <p class="text-slate-500">Suggested batch</p>
                                                    <p class="mt-1 font-semibold text-slate-900">
                                                        {{ $suggestedQty }} portion{{ $suggestedQty == 1 ? '' : 's' }}
                                                    </p>
                                                </div>

                                                <div class="rounded-2xl border border-white/80 bg-white/80 px-3 py-2">
                                                    <p class="text-slate-500">Max possible now</p>
                                                    <p class="mt-1 font-semibold text-slate-900">
                                                        {{ $maxPossible }} portion{{ $maxPossible == 1 ? '' : 's' }}
                                                    </p>
                                                </div>
                                            </div>

                                            <p class="mt-3 text-sm text-slate-700">
                                                @if($productionStatus === 'can_produce')
                                                    Ingredients are enough for normal production right now.
                                                @elseif($productionStatus === 'limited')
                                                    Production is possible, but only for a smaller batch based on current ingredients.
                                                @else
                                                    Production is blocked. Restock ingredients first before producing this item.
                                                @endif
                                            </p>

                                            @if($missingIngredients->count() > 0)
                                                <div class="mt-3">
                                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-red-700">Missing Ingredients</p>
                                                    <div class="mt-2 flex flex-wrap gap-2">
                                                        @foreach($missingIngredients as $ingredientName)
                                                            <span class="inline-flex items-center rounded-full bg-white px-3 py-1 text-xs font-semibold text-red-700 border border-red-200">
                                                                {{ $ingredientName }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex flex-col sm:flex-row lg:flex-col gap-2 shrink-0">
                                            @if(Route::has('kitchen-production.create'))
                                                @if($productionStatus !== 'blocked')
                                                    <a href="{{ route('kitchen-production.create', ['product_id' => $item['id'], 'suggest_qty' => $suggestedQty, 'remarks' => $remarks]) }}"
                                                       class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition {{ $buttonClass }}">
                                                        {{ $productionStatus === 'limited' ? 'Produce Limited Batch' : 'Produce Now' }}
                                                    </a>

                                                    <a href="{{ route('kitchen-production.create', ['product_id' => $item['id'], 'suggest_qty' => $maxPossible, 'remarks' => 'Maximum feasible production batch']) }}"
                                                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                                        Produce Max
                                                    </a>
                                                @else
                                                    <a href="{{ route('ingredients.index') }}"
                                                       class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                                                        Check Ingredients
                                                    </a>

                                                    <a href="{{ route('stock-in.create') }}"
                                                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                                        Restock First
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="font-semibold text-emerald-700">No product alerts right now.</p>
                            <p class="mt-1 text-sm text-emerald-600">Finished product stock is in good condition.</p>
                        </div>
                    @endif
                </div>

                <div class="xl:col-span-2 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Kitchen Summary</h2>
                            <p class="text-sm text-slate-500">Quick breakdown of what needs action today.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Out-of-stock products</p>
                                    <p class="mt-1 text-2xl font-bold text-red-700">{{ $outCount }}</p>
                                </div>
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Urgent</span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Can produce now</p>
                                    <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $canProduceCount }}</p>
                                </div>
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Ready</span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Limited batches</p>
                                    <p class="mt-1 text-2xl font-bold text-amber-700">{{ $limitedCount }}</p>
                                </div>
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">Watch Stock</span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Blocked products</p>
                                    <p class="mt-1 text-2xl font-bold text-red-700">{{ $blockedCount }}</p>
                                </div>
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Restock Needed</span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-4">
                            <h3 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-400">Workflow Tip</h3>
                            <p class="mt-2 text-sm text-slate-600">
                                Prioritize out-of-stock items that can still be produced now. Handle blocked items by restocking missing ingredients before attempting production.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-slate-900">Ingredient Alerts</h2>
                        <span class="text-xs font-medium text-slate-400">Raw materials</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($lowStock as $item)
                            @php
                                $stockValue = (float) ($item->{$col} ?? 0);
                                $threshold = (float) ($item->threshold_level ?? 0);
                                $criticalThreshold = max(1, $threshold / 2);
                                $isCritical = $stockValue <= $criticalThreshold;
                            @endphp

                            <div class="rounded-2xl border p-4 {{ $isCritical ? 'border-red-200 bg-red-50' : 'border-amber-200 bg-amber-50' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold text-slate-900 text-sm sm:text-base">{{ $item->name }}</h3>
                                        <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                            Stock: {{ number_format($stockValue, 3) }} / Threshold: {{ number_format($threshold, 3) }}
                                        </p>
                                    </div>

                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $isCritical ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ number_format($stockValue, 3) }}
                                    </span>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        @if($isCritical)
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                                Critical
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                Low
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('stock-in.create', ['ingredient_id' => $item->id]) }}"
                                       class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                        Quick Stock-In
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                                <p class="text-sm font-semibold text-emerald-700">No ingredient alerts right now.</p>
                                <p class="mt-1 text-xs text-emerald-600">Kitchen ingredient inventory is in good condition.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                        <h2 class="text-lg font-semibold text-slate-900">Ingredient Stock Overview</h2>
                        <span class="text-xs font-medium text-slate-400">Light mode only</span>
                    </div>

                    <div class="relative h-80">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <h2 class="text-lg font-semibold text-slate-900">Detailed Ingredient Stock Table</h2>
                    <span class="text-xs font-medium text-slate-400">For quick kitchen review</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full overflow-hidden rounded-2xl border border-slate-200 text-sm">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Ingredient</th>
                                <th class="px-4 py-3 text-left font-semibold">Stock</th>
                                <th class="px-4 py-3 text-left font-semibold">Threshold</th>
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($chartLabels as $index => $ingredientName)
                                @php
                                    $stockValue = (float) ($chartData[$index] ?? 0);
                                    $ingredientModel = $allIngredients[$index] ?? null;
                                    $threshold = (float) ($ingredientModel->threshold_level ?? 0);
                                    $criticalThreshold = max(1, $threshold / 2);
                                @endphp
                                <tr class="bg-white">
                                    <td class="px-4 py-3 text-slate-700">{{ $ingredientName }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ number_format($stockValue, 3) }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ number_format($threshold, 3) }}</td>
                                    <td class="px-4 py-3">
                                        @if($threshold > 0 && $stockValue <= $criticalThreshold)
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                                Critical
                                            </span>
                                        @elseif($threshold > 0 && $stockValue <= $threshold)
                                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                Low
                                            </span>
                                        @else
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                Good
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            @if(count($chartLabels) === 0)
                                <tr>
                                    <td colspan="4" class="px-4 py-5 text-center text-slate-500">
                                        No ingredient data available.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('stockChart');
        const commonFontColor = '#475569';
        const commonGridColor = '#e2e8f0';

        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Stock',
                        data: @json($chartData),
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
    </script>
</x-app-layout>