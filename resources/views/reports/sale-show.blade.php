<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Transaction Details</h1>
                    <p class="text-sm text-gray-500">Detailed view of sale transaction #{{ $sale->id }}</p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('receipts.show', $sale) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Print Receipt
                    </a>

                    <a href="{{ route('reports.sales') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Back to Sales Report
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white shadow rounded-xl p-5">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Transaction Information</h2>

                    <div class="space-y-3 text-sm text-gray-700">
                        <div class="flex justify-between border-b pb-2">
                            <span class="font-medium">Sale ID</span>
                            <span>#{{ $sale->id }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="font-medium">Date & Time</span>
                            <span>{{ \Carbon\Carbon::parse($sale->sale_datetime)->format('M d, Y h:i A') }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="font-medium">Payment Method</span>
                            <span>{{ strtoupper($sale->payment_method ?? 'N/A') }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="font-medium">Amount Paid</span>
                            <span>₱{{ number_format($sale->amount_paid ?? 0, 2) }}</span>
                        </div>

                        <div class="flex justify-between border-b pb-2">
                            <span class="font-medium">Change</span>
                            <span>₱{{ number_format($sale->change_amount ?? 0, 2) }}</span>
                        </div>

                        <div class="flex justify-between pt-2">
                            <span class="font-semibold text-base">Total Amount</span>
                            <span class="font-bold text-lg text-green-600">₱{{ number_format($sale->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded-xl p-5">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Transaction Summary</h2>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 rounded-xl p-4">
                            <p class="text-sm text-gray-500">Items in Transaction</p>
                            <h3 class="text-2xl font-bold text-blue-600">{{ $sale->items->count() }}</h3>
                        </div>

                        <div class="bg-purple-50 rounded-xl p-4">
                            <p class="text-sm text-gray-500">Total Quantity</p>
                            <h3 class="text-2xl font-bold text-purple-600">{{ $sale->items->sum('qty') }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-5">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Sold Items</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Product</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Qty</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Unit Price</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sale->items as $item)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $item->product->name ?? 'Deleted Product' }}</td>
                                    <td class="px-4 py-3">{{ $item->qty }}</td>
                                    <td class="px-4 py-3">₱{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-4 py-3">₱{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                        No sale items found for this transaction.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-800">Grand Total</td>
                                <td class="px-4 py-3 font-bold text-green-600">₱{{ number_format($sale->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>