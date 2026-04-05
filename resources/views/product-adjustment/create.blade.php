<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Product Adjustment</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Deduct finished product stock for expired, damaged, spoilage, staff meal, and manual corrections.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('product-adjustment.history') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Adjustment History
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Back to Products
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
                <div class="xl:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Adjust Product Stock</h2>
                    <p class="mt-1 text-sm text-slate-500">Use this when finished products are no longer sellable or need manual deduction.</p>

                    <form method="POST" action="{{ route('product-adjustment.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="product_id" class="mb-1 block text-sm font-medium text-slate-700">Product</label>
                            <select
                                id="product_id"
                                name="product_id"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                            >
                                <option value="">Select product</option>
                                @foreach($products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        {{ (string) old('product_id', $selectedProductId) === (string) $product->id ? 'selected' : '' }}
                                    >
                                        {{ $product->name }} (Current Stock: {{ $product->stock_qty }} portion{{ $product->stock_qty == 1 ? '' : 's' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="adjustment_type" class="mb-1 block text-sm font-medium text-slate-700">Adjustment Type</label>
                            <select
                                id="adjustment_type"
                                name="adjustment_type"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                            >
                                <option value="">Select type</option>
                                <option value="expired" {{ old('adjustment_type') === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="damaged" {{ old('adjustment_type') === 'damaged' ? 'selected' : '' }}>Damaged</option>
                                <option value="spoilage" {{ old('adjustment_type') === 'spoilage' ? 'selected' : '' }}>Spoilage</option>
                                <option value="staff_meal" {{ old('adjustment_type') === 'staff_meal' ? 'selected' : '' }}>Staff Meal</option>
                                <option value="manual_correction" {{ old('adjustment_type') === 'manual_correction' ? 'selected' : '' }}>Manual Correction</option>
                                <option value="returned_disposal" {{ old('adjustment_type') === 'returned_disposal' ? 'selected' : '' }}>Returned / Disposal</option>
                            </select>
                        </div>

                        <div>
                            <label for="qty" class="mb-1 block text-sm font-medium text-slate-700">Qty to Remove</label>
                            <input
                                type="number"
                                min="1"
                                step="1"
                                id="qty"
                                name="qty"
                                value="{{ old('qty') }}"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Enter number of portions"
                                required
                            >
                        </div>

                        <div>
                            <label for="remarks" class="mb-1 block text-sm font-medium text-slate-700">Remarks</label>
                            <textarea
                                id="remarks"
                                name="remarks"
                                rows="4"
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                placeholder="Optional details, batch issue, reason, note..."
                            >{{ old('remarks') }}</textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition"
                            >
                                Save Adjustment
                            </button>

                            <a
                                href="{{ route('product-adjustment.create') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                            >
                                Reset Form
                            </a>
                        </div>
                    </form>
                </div>

                <div class="xl:col-span-3 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Recent Product Adjustments</h2>
                            <p class="text-sm text-slate-500">Latest finished product deductions for wastage and corrections.</p>
                        </div>

                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            {{ $recentAdjustments->count() }} record{{ $recentAdjustments->count() === 1 ? '' : 's' }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        @forelse($recentAdjustments as $log)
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

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">
                                                {{ str_replace('_', ' ', ucfirst($log->adjustment_type)) }}
                                            </span>

                                            <span class="inline-flex items-center rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-700 border border-slate-200">
                                                {{ optional($log->created_at)->format('M d, Y h:i A') }}
                                            </span>
                                        </div>

                                        <h3 class="mt-3 text-lg font-semibold text-slate-900">
                                            {{ $log->product->name ?? 'Unknown Product' }}
                                        </h3>

                                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                                            <div class="rounded-xl border border-white/80 bg-white px-3 py-2">
                                                <p class="text-slate-500">Qty Removed</p>
                                                <p class="mt-1 font-semibold text-slate-900">{{ $log->qty }}</p>
                                            </div>

                                            <div class="rounded-xl border border-white/80 bg-white px-3 py-2">
                                                <p class="text-slate-500">Old Stock</p>
                                                <p class="mt-1 font-semibold text-slate-900">{{ $log->old_stock }}</p>
                                            </div>

                                            <div class="rounded-xl border border-white/80 bg-white px-3 py-2">
                                                <p class="text-slate-500">New Stock</p>
                                                <p class="mt-1 font-semibold text-slate-900">{{ $log->new_stock }}</p>
                                            </div>
                                        </div>

                                        <p class="mt-3 text-sm text-slate-600">
                                            <span class="font-semibold">By:</span> {{ $log->user->name ?? 'System / Unknown' }}
                                        </p>

                                        @if($log->remarks)
                                            <p class="mt-2 text-sm text-slate-600">
                                                <span class="font-semibold">Remarks:</span> {{ $log->remarks }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                                <p class="font-semibold text-emerald-700">No product adjustments yet.</p>
                                <p class="mt-1 text-sm text-emerald-600">Adjustment records will appear here after the first product deduction.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>