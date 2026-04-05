<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Product Adjustment History</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Review finished product deductions for expired, damaged, spoilage, and manual corrections.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('product-adjustment.create') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                        New Adjustment
                    </a>

                    <a href="{{ route('product-adjustment.export.csv', request()->query()) }}"
                       class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                        Export CSV
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-slate-900 mb-4">Filter Product Adjustments</h2>

                    <form method="GET" action="{{ route('product-adjustment.history') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Search</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search product, remarks..."
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Product</label>
                            <select name="product_id" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Products</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ (string) $productId === (string) $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Type</label>
                            <select name="adjustment_type" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="expired" {{ $adjustmentType === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="damaged" {{ $adjustmentType === 'damaged' ? 'selected' : '' }}>Damaged</option>
                                <option value="spoilage" {{ $adjustmentType === 'spoilage' ? 'selected' : '' }}>Spoilage</option>
                                <option value="staff_meal" {{ $adjustmentType === 'staff_meal' ? 'selected' : '' }}>Staff Meal</option>
                                <option value="manual_correction" {{ $adjustmentType === 'manual_correction' ? 'selected' : '' }}>Manual Correction</option>
                                <option value="returned_disposal" {{ $adjustmentType === 'returned_disposal' ? 'selected' : '' }}>Returned / Disposal</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Date From</label>
                            <input
                                type="date"
                                name="date_from"
                                value="{{ $dateFrom }}"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Date To</label>
                            <input
                                type="date"
                                name="date_to"
                                value="{{ $dateTo }}"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        <div class="md:col-span-2 xl:col-span-5 flex flex-wrap gap-2 pt-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition"
                            >
                                Apply Filters
                            </button>

                            <a
                                href="{{ route('product-adjustment.history') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                            >
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full overflow-hidden rounded-2xl border border-slate-200 text-sm">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Date</th>
                                <th class="px-4 py-3 text-left font-semibold">Product</th>
                                <th class="px-4 py-3 text-left font-semibold">Type</th>
                                <th class="px-4 py-3 text-left font-semibold">Qty Removed</th>
                                <th class="px-4 py-3 text-left font-semibold">Old Stock</th>
                                <th class="px-4 py-3 text-left font-semibold">New Stock</th>
                                <th class="px-4 py-3 text-left font-semibold">User</th>
                                <th class="px-4 py-3 text-left font-semibold">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($logs as $log)
                                @php
                                    $badgeClass = match ($log->adjustment_type) {
                                        'expired' => 'bg-red-100 text-red-700',
                                        'damaged' => 'bg-orange-100 text-orange-700',
                                        'spoilage' => 'bg-amber-100 text-amber-700',
                                        'staff_meal' => 'bg-blue-100 text-blue-700',
                                        'manual_correction' => 'bg-violet-100 text-violet-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp

                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-4 py-3 text-slate-700 whitespace-nowrap">
                                        {{ optional($log->created_at)->format('M d, Y h:i A') }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-slate-900">
                                        {{ $log->product->name ?? 'Unknown Product' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">
                                            {{ str_replace('_', ' ', ucfirst($log->adjustment_type)) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        {{ $log->qty }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->old_stock }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->new_stock }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->user->name ?? 'System / Unknown' }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->remarks ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                        No product adjustment logs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>