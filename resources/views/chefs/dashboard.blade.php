<x-app-layout>
    <div class="py-4 px-3 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-5">

            {{-- Header --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Chef Dashboard</h1>
                    <p class="text-sm text-gray-500">
                        Monitor ingredient stock levels and kitchen inventory in real time.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="{{ route('ingredients.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm">
                        View Ingredients
                    </a>

                    <a href="{{ route('stock-in.create') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 rounded-xl text-sm font-medium text-white hover:bg-blue-700 shadow-sm">
                        Stock In
                    </a>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow p-4 sm:p-5">
                    <p class="text-sm text-gray-500">Total Ingredients</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-gray-800">
                        {{ $totalIngredients }}
                    </h2>
                    <p class="mt-1 text-xs text-gray-400">Tracked kitchen items</p>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl shadow p-4 sm:p-5">
                    <p class="text-sm text-yellow-700">Low Stock</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-yellow-800">
                        {{ $lowStock->count() }}
                    </h2>
                    <p class="mt-1 text-xs text-yellow-700">At or below {{ $lowStockThreshold }}</p>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-2xl shadow p-4 sm:p-5">
                    <p class="text-sm text-red-700">Critical Stock</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-red-800">
                        {{ $criticalStock->count() }}
                    </h2>
                    <p class="mt-1 text-xs text-red-700">At or below {{ $criticalStockThreshold }}</p>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-2xl shadow p-4 sm:p-5">
                    <p class="text-sm text-green-700">Stock Status</p>
                    <h2 class="mt-2 text-lg sm:text-2xl font-bold text-green-800">
                        {{ $lowStock->count() > 0 ? 'Needs Attention' : 'Healthy' }}
                    </h2>
                    <p class="mt-1 text-xs text-green-700">Current kitchen inventory condition</p>
                </div>
            </div>

            {{-- Critical Alert Banner --}}
            @if($criticalStock->count() > 0)
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-lg font-semibold text-red-800">
                                Critical stock alert
                            </h2>
                            <p class="text-sm text-red-700 mt-1">
                                {{ $criticalStock->count() }} ingredient{{ $criticalStock->count() > 1 ? 's are' : ' is' }} critically low and may affect kitchen operations.
                            </p>
                        </div>

                        <a href="{{ route('stock-in.create') }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-red-600 rounded-xl text-sm font-medium text-white hover:bg-red-700">
                            Restock Now
                        </a>
                    </div>
                </div>
            @endif

            {{-- Low Stock Cards + Chart --}}
            <div class="grid grid-cols-1 xl:grid-cols-5 gap-5">
                {{-- Low Stock List --}}
                <div class="xl:col-span-2 bg-white rounded-2xl shadow p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Low Stock Items</h2>
                        <span class="text-xs text-gray-400">Mobile-friendly view</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($lowStock as $item)
                            @php
                                $stockValue = $item->{$col} ?? 0;
                                $isCritical = $stockValue <= $criticalStockThreshold;
                            @endphp

                            <div class="rounded-xl border p-4 {{ $isCritical ? 'border-red-200 bg-red-50' : 'border-yellow-200 bg-yellow-50' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold text-gray-800 text-sm sm:text-base">
                                            {{ $item->name }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                            Current stock
                                        </p>
                                    </div>

                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $isCritical ? 'bg-red-600 text-white' : 'bg-yellow-500 text-white' }}">
                                        {{ $stockValue }}
                                    </span>
                                </div>

                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <div>
                                        @if($isCritical)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                                Critical
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                                Low
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('stock-in.create', ['ingredient_id' => $item->id]) }}"
                                       class="inline-flex items-center justify-center px-3 py-2 bg-blue-600 rounded-lg text-xs font-medium text-white hover:bg-blue-700">
                                        Quick Stock-In
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                                <p class="text-sm font-medium text-green-700">No low stock items right now.</p>
                                <p class="text-xs text-green-600 mt-1">Kitchen inventory is in good condition.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Chart --}}
                <div class="xl:col-span-3 bg-white rounded-2xl shadow p-4 sm:p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Ingredient Stock Overview</h2>
                        <span class="text-xs text-gray-400">Tap and scroll on mobile if needed</span>
                    </div>

                    <div class="relative h-72 sm:h-80">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl shadow p-4 sm:p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Detailed Stock Table</h2>
                    <span class="text-xs text-gray-400">For quick ingredient review</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Ingredient</th>
                                <th class="px-4 py-3 text-left">Stock</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chartLabels as $index => $ingredientName)
                                @php
                                    $stockValue = $chartData[$index] ?? 0;
                                    $ingredientModel = $allIngredients[$index] ?? null;
                                @endphp
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $ingredientName }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $stockValue }}</td>
                                    <td class="px-4 py-3">
                                        @if($stockValue <= $criticalStockThreshold)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                                Critical
                                            </span>
                                        @elseif($stockValue <= $lowStockThreshold)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                                Low
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                                Good
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($ingredientModel)
                                            <a href="{{ route('stock-in.create', ['ingredient_id' => $ingredientModel->id]) }}"
                                               class="inline-flex items-center justify-center px-3 py-2 bg-blue-600 rounded-lg text-xs font-medium text-white hover:bg-blue-700">
                                                Stock In
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            @if(count($chartLabels) === 0)
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">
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

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Stock',
                    data: @json($chartData),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>