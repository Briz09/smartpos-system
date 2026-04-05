<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Sales Report</h1>
                    <p class="text-sm text-gray-500">View sales summary, daily performance, and top-selling products.</p>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-4 mb-6">
                <form method="GET" action="{{ route('reports.sales') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input
                            type="date"
                            name="start_date"
                            value="{{ request('start_date', $startDate->format('Y-m-d')) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input
                            type="date"
                            name="end_date"
                            value="{{ request('end_date', $endDate->format('Y-m-d')) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                        >
                    </div>

                    <div class="flex gap-2 md:col-span-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Filter
                        </button>

                        <a href="{{ route('reports.sales') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                            Reset
                        </a>

                        <a
                            href="{{ route('reports.sales.pdf', ['start_date' => request('start_date', $startDate->format('Y-m-d')), 'end_date' => request('end_date', $endDate->format('Y-m-d'))]) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                        >
                            Export PDF
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-sm text-gray-500">Total Sales</p>
                    <h2 class="text-2xl font-bold text-green-600">₱{{ number_format($totalSales, 2) }}</h2>
                </div>

                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-sm text-gray-500">Total Transactions</p>
                    <h2 class="text-2xl font-bold text-blue-600">{{ $totalTransactions }}</h2>
                </div>

                <div class="bg-white shadow rounded-xl p-5">
                    <p class="text-sm text-gray-500">Total Items Sold</p>
                    <h2 class="text-2xl font-bold text-purple-600">{{ $totalItemsSold }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white shadow rounded-xl p-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Daily Sales Chart</h2>
                    <div class="relative h-80">
                        <canvas id="dailySalesChart"></canvas>
                    </div>
                </div>

                <div class="bg-white shadow rounded-xl p-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Top Products Chart</h2>
                    <div class="relative h-80">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-4 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Sales Transactions</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Sale ID</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Date</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Total Amount</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $sale->id }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($sale->sale_datetime)->format('M d, Y h:i A') }}</td>
                                    <td class="px-4 py-2">₱{{ number_format($sale->total_amount, 2) }}</td>
                                    <td class="px-4 py-2">
                                        <a
                                            href="{{ route('reports.sales.show', $sale) }}"
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700"
                                        >
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                        No sales found for this date range.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $sales->links() }}
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-4 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Daily Sales Summary</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Date</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Transactions</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Total Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailySales as $day)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($day->sale_date)->format('M d, Y') }}</td>
                                    <td class="px-4 py-2">{{ $day->total_transactions }}</td>
                                    <td class="px-4 py-2">₱{{ number_format($day->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                        No daily summary available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Top 10 Best-Selling Products</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Product</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Quantity Sold</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bestSellingProducts as $item)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $item->product->name ?? 'Deleted Product' }}</td>
                                    <td class="px-4 py-2">{{ $item->total_qty }}</td>
                                    <td class="px-4 py-2">₱{{ number_format($item->total_revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                        No product sales data available.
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
        const dailySalesLabels = @json($dailyChartLabels);
        const dailySalesData = @json($dailyChartSales);

        const topProductLabels = @json($topProductChartLabels);
        const topProductData = @json($topProductChartQty);

        const dailySalesCtx = document.getElementById('dailySalesChart');

        if (dailySalesCtx) {
            new Chart(dailySalesCtx, {
                type: 'bar',
                data: {
                    labels: dailySalesLabels,
                    datasets: [{
                        label: 'Daily Sales',
                        data: dailySalesData,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        const topProductsCtx = document.getElementById('topProductsChart');

        if (topProductsCtx) {
            new Chart(topProductsCtx, {
                type: 'pie',
                data: {
                    labels: topProductLabels,
                    datasets: [{
                        label: 'Top Products',
                        data: topProductData,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    </script>
</x-app-layout>