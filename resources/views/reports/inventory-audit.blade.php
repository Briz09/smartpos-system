<x-app-layout>
    <div class="min-h-screen bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Inventory Audit Report</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Review inventory movement, stock levels, and ingredient status for audit and decision-making.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-sm text-gray-500">Ingredients</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-800">{{ $summary['ingredient_count'] }}</h2>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-2xl shadow p-5">
                    <p class="text-sm text-green-700">Good</p>
                    <h2 class="mt-2 text-3xl font-bold text-green-800">{{ $summary['good_count'] }}</h2>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl shadow p-5">
                    <p class="text-sm text-yellow-700">Low</p>
                    <h2 class="mt-2 text-3xl font-bold text-yellow-800">{{ $summary['low_count'] }}</h2>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-2xl shadow p-5">
                    <p class="text-sm text-red-700">Critical</p>
                    <h2 class="mt-2 text-3xl font-bold text-red-800">{{ $summary['critical_count'] }}</h2>
                </div>

                <div class="bg-red-100 border border-red-300 rounded-2xl shadow p-5">
                    <p class="text-sm text-red-800">Out of Stock</p>
                    <h2 class="mt-2 text-3xl font-bold text-red-900">{{ $summary['out_count'] }}</h2>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Filter Report</h2>
                </div>

                <form method="GET" action="{{ route('reports.inventory-audit') }}" class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search Ingredient</label>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search ingredient..."
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                        <input
                            type="date"
                            name="date_from"
                            value="{{ $dateFrom }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                        <input
                            type="date"
                            name="date_to"
                            value="{{ $dateTo }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                        >
                    </div>

                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl transition"
                        >
                            Apply
                        </button>

                        <a
                            href="{{ route('reports.inventory-audit') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-xl transition"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Ingredient Audit Summary</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Ingredient</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Current Stock</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Threshold</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Status</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Total In</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Total Out</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Stock In</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Sales Deduction</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Adjustment</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Log Entries</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($auditRows as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 border-b font-medium text-gray-800">
                                        {{ $row['name'] }}
                                        <div class="text-xs text-gray-500 mt-1">{{ strtoupper($row['unit']) }}</div>
                                    </td>

                                    <td class="px-4 py-3 border-b text-gray-800">
                                        {{ number_format($row['current_stock'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-gray-700">
                                        {{ number_format($row['threshold_level'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b">
                                        @if($row['status'] === 'Out of Stock')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Out of Stock
                                            </span>
                                        @elseif($row['status'] === 'Critical')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Critical
                                            </span>
                                        @elseif($row['status'] === 'Low')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                                Low
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Good
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 border-b text-green-700 font-medium">
                                        {{ number_format($row['total_in'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-red-700 font-medium">
                                        {{ number_format($row['total_out'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-blue-700">
                                        {{ number_format($row['manual_stock_in'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-purple-700">
                                        {{ number_format($row['sales_deduction'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-yellow-700">
                                        {{ number_format($row['adjustment_total'], 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-gray-700">
                                        {{ $row['entry_count'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                        No audit data found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>