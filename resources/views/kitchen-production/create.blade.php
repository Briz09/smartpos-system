<x-app-layout>
    @php
        $querySuggestedQty = (int) request('suggest_qty', 0);
        $selectedProduct = collect($products ?? [])->firstWhere('id', (int) $selectedProductId);
        $defaultQty = old('qty', $querySuggestedQty > 0 ? $querySuggestedQty : '');
        $defaultRemarks = old('remarks', request('remarks', ''));

        $insights = $productionInsights ?? null;
        $maxPossible = (int) ($insights['max_possible'] ?? 0);
        $productionStatus = $insights['status'] ?? null;
        $missingIngredients = $insights['missing'] ?? [];
        $ingredientDetails = $insights['details'] ?? [];

        $suggestedQty = $querySuggestedQty > 0
            ? $querySuggestedQty
            : ($maxPossible > 0 ? min($maxPossible, 5) : 0);

        $statusCardClass = match ($productionStatus) {
            'ok' => 'border-emerald-200 bg-emerald-50',
            'limited' => 'border-amber-200 bg-amber-50',
            'blocked' => 'border-red-200 bg-red-50',
            default => 'border-slate-200 bg-slate-50',
        };

        $statusBadgeClass = match ($productionStatus) {
            'ok' => 'bg-emerald-100 text-emerald-700',
            'limited' => 'bg-amber-100 text-amber-700',
            'blocked' => 'bg-red-100 text-red-700',
            default => 'bg-slate-100 text-slate-700',
        };

        $statusLabel = match ($productionStatus) {
            'ok' => 'Can Produce',
            'limited' => 'Limited',
            'blocked' => 'Blocked',
            default => 'Select Product',
        };

        $statusMessage = match ($productionStatus) {
            'ok' => 'Enough ingredients are available for normal production.',
            'limited' => 'Production is possible, but ingredient stock limits the batch size.',
            'blocked' => 'Production is blocked because one or more ingredients are insufficient.',
            default => 'Choose a product to see ingredient feasibility and maximum production.',
        };
    @endphp

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Kitchen Production</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Convert raw ingredients into finished product portions with real-time production guidance.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('chef.dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Chef Dashboard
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

            <div class="rounded-3xl border {{ $statusCardClass }} p-5 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusBadgeClass }}">
                                {{ $statusLabel }}
                            </span>

                            @if($selectedProduct)
                                <span class="inline-flex items-center rounded-full border border-white bg-white/80 px-3 py-1 text-xs font-bold text-slate-700">
                                    {{ $selectedProduct->name }}
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-3 text-lg font-semibold text-slate-900">Production Feasibility</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $statusMessage }}
                        </p>
                    </div>

                    @if($selectedProduct)
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 lg:min-w-[420px]">
                            <div class="rounded-2xl border border-white/80 bg-white/80 px-4 py-3">
                                <p class="text-sm text-slate-500">Current Stock</p>
                                <p class="mt-1 font-semibold text-slate-900">
                                    {{ $selectedProduct->stock_qty }} portion{{ $selectedProduct->stock_qty == 1 ? '' : 's' }}
                                </p>
                            </div>

                            <div class="rounded-2xl border border-white/80 bg-white/80 px-4 py-3">
                                <p class="text-sm text-slate-500">Max Possible Now</p>
                                <p class="mt-1 font-semibold text-slate-900">
                                    {{ $maxPossible }} portion{{ $maxPossible == 1 ? '' : 's' }}
                                </p>
                            </div>

                            <div class="rounded-2xl border border-white/80 bg-white/80 px-4 py-3">
                                <p class="text-sm text-slate-500">Suggested Batch</p>
                                <p class="mt-1 font-semibold text-slate-900">
                                    {{ $suggestedQty > 0 ? $suggestedQty : 0 }} portion{{ $suggestedQty == 1 ? '' : 's' }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                @if($selectedProduct)
                    <div class="mt-4 flex flex-wrap gap-2">
                        @if($maxPossible > 0)
                            <button type="button"
                                    class="quick-qty-btn inline-flex items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 transition"
                                    data-qty="{{ $suggestedQty }}"
                                    data-remarks="{{ $productionStatus === 'limited' ? 'Limited stock production batch' : 'Suggested production batch' }}">
                                Use Suggested Batch
                            </button>

                            <button type="button"
                                    class="quick-qty-btn inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                                    data-qty="{{ $maxPossible }}"
                                    data-remarks="Maximum feasible production batch">
                                Produce Max Possible
                            </button>

                            <button type="button"
                                    class="quick-qty-btn inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                                    data-qty="{{ min($maxPossible, 10) }}"
                                    data-remarks="Bulk production batch">
                                Quick Fill {{ min($maxPossible, 10) }}
                            </button>
                        @else
                            <a href="{{ route('ingredients.index') }}"
                               class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                                Check Ingredient Stock
                            </a>

                            <a href="{{ route('stock-in.create') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Restock Ingredients
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            @if($selectedProduct && count($missingIngredients) > 0)
                <div class="rounded-3xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-red-900">Missing or Insufficient Ingredients</h2>
                            <p class="mt-1 text-sm text-red-700">
                                These ingredients currently block production for this product.
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($missingIngredients as $ingredientName)
                            <span class="inline-flex items-center rounded-full bg-white px-3 py-1.5 text-sm font-semibold text-red-700 border border-red-200">
                                {{ $ingredientName }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($selectedProduct && count($ingredientDetails) > 0)
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Ingredient Requirement Preview</h2>
                            <p class="text-sm text-slate-500">
                                Preview the maximum portions possible based on current ingredient stock.
                            </p>
                        </div>

                        <span class="text-xs font-medium text-slate-400">
                            Real-time feasibility
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full overflow-hidden rounded-2xl border border-slate-200 text-sm">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold">Ingredient</th>
                                    <th class="px-4 py-3 text-left font-semibold">Available</th>
                                    <th class="px-4 py-3 text-left font-semibold">Needed / Portion</th>
                                    <th class="px-4 py-3 text-left font-semibold">Max Portions</th>
                                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($ingredientDetails as $detail)
                                    @php
                                        $detailMax = (int) ($detail['max_possible'] ?? 0);
                                        $detailStatusClass = $detailMax <= 0
                                            ? 'bg-red-100 text-red-700'
                                            : ($detailMax < 5 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');

                                        $detailStatusLabel = $detailMax <= 0
                                            ? 'Blocked'
                                            : ($detailMax < 5 ? 'Limited' : 'Available');
                                    @endphp
                                    <tr class="bg-white">
                                        <td class="px-4 py-3 text-slate-700">{{ $detail['ingredient'] }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-900">{{ number_format((float) $detail['available'], 3) }}</td>
                                        <td class="px-4 py-3 text-slate-700">{{ number_format((float) $detail['needed_per_portion'], 3) }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $detailMax }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $detailStatusClass }}">
                                                {{ $detailStatusLabel }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('kitchen-production.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="product_id" class="mb-1 block text-sm font-medium text-slate-700">
                            Product
                        </label>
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
                        <label for="qty" class="mb-1 block text-sm font-medium text-slate-700">
                            Portions to Produce
                        </label>
                        <input
                            type="number"
                            min="1"
                            step="1"
                            id="qty"
                            name="qty"
                            value="{{ $defaultQty }}"
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Enter number of portions"
                            required
                        >
                        @if($selectedProduct && $maxPossible > 0)
                            <p class="mt-2 text-xs text-slate-500">
                                Maximum feasible production right now: <span class="font-semibold text-slate-700">{{ $maxPossible }}</span> portion{{ $maxPossible == 1 ? '' : 's' }}.
                            </p>
                        @elseif($selectedProduct)
                            <p class="mt-2 text-xs text-red-600">
                                Production is currently blocked until ingredients are restocked.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="remarks" class="mb-1 block text-sm font-medium text-slate-700">
                            Remarks
                        </label>
                        <input
                            type="text"
                            id="remarks"
                            name="remarks"
                            value="{{ $defaultRemarks }}"
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="e.g. Morning prep batch"
                            required
                        >
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition"
                            {{ $selectedProduct && $maxPossible <= 0 ? 'disabled' : '' }}
                        >
                            Save Production
                        </button>

                        <a
                            href="{{ route('products.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                        >
                            Back to Products
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productSelect = document.getElementById('product_id');
            const qtyInput = document.getElementById('qty');
            const remarksInput = document.getElementById('remarks');
            const quickQtyButtons = document.querySelectorAll('.quick-qty-btn');

            if (productSelect) {
                productSelect.addEventListener('change', function () {
                    const selectedProductId = this.value;

                    if (selectedProductId) {
                        const url = new URL(window.location.href);
                        url.searchParams.set('product_id', selectedProductId);
                        window.location.href = url.toString();
                    }
                });
            }

            if (productSelect && qtyInput && productSelect.value !== '') {
                qtyInput.focus();
                qtyInput.select();
            }

            quickQtyButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    const qty = this.getAttribute('data-qty');
                    const remarks = this.getAttribute('data-remarks');

                    if (qtyInput) {
                        qtyInput.value = qty;
                        qtyInput.focus();
                        qtyInput.select();
                    }

                    if (remarksInput && remarks) {
                        remarksInput.value = remarks;
                    }
                });
            });
        });
    </script>
</x-app-layout>