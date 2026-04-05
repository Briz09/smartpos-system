<x-app-layout>
    @php
        $groupedHistory = collect($history ?? [])->groupBy(function ($batch) {
            return ($batch['product_name'] ?? 'Unknown Product') . '|' . ($batch['product_id'] ?? '0');
        });
    @endphp

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Kitchen Production History</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Grouped by product so repeated items like Beef Tapa stay in one section only.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a
                        href="{{ route('kitchen-production.create') }}"
                        class="inline-flex items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 transition"
                    >
                        Open Production
                    </a>

                    <a
                        href="{{ route('inventory-logs.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                    >
                        View Inventory Logs
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-slate-900 mb-4">Filter Production History</h2>

                    <form method="GET" action="{{ route('kitchen-production.history') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Search</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search product, remarks, user..."
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">User</label>
                            <select name="user_id" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Users</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (string) $userId === (string) $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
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

                        <div class="md:col-span-2 xl:col-span-4 flex flex-wrap gap-2 pt-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition"
                            >
                                Apply Filters
                            </button>

                            <a
                                href="{{ route('kitchen-production.history') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                            >
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="space-y-4">
                    @forelse($groupedHistory as $groupKey => $batches)
                        @php
                            $firstBatch = $batches->first();
                            $productName = $firstBatch['product_name'] ?? 'Unknown Product';
                            $productId = $firstBatch['product_id'] ?? null;
                            $totalProduced = $batches->sum(fn ($batch) => (int) ($batch['produced_qty'] ?? 0));
                            $totalBatches = $batches->count();

                            $combinedIngredients = $batches
                                ->flatMap(fn ($batch) => collect($batch['ingredient_items'] ?? []))
                                ->groupBy('ingredient_name')
                                ->map(fn ($items, $ingredientName) => [
                                    'ingredient_name' => $ingredientName,
                                    'qty' => $items->sum(fn ($item) => (float) ($item['qty'] ?? 0)),
                                ])
                                ->sortBy('ingredient_name')
                                ->values();
                        @endphp

                        <div x-data="{ open: false }" class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                            <button
                                type="button"
                                @click="open = !open"
                                class="w-full px-4 py-4 text-left hover:bg-slate-50 transition"
                            >
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-bold text-orange-700">
                                                {{ $totalBatches }} batch{{ $totalBatches === 1 ? '' : 'es' }}
                                            </span>

                                            @if($productId)
                                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                                    Product #{{ $productId }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="mt-2 text-lg font-semibold text-slate-900">
                                            {{ $productName }}
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Total produced: {{ $totalProduced }} portion{{ $totalProduced === 1 ? '' : 's' }}
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 lg:w-auto">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">Batches</p>
                                            <p class="mt-1 text-base font-bold text-slate-900">{{ $totalBatches }}</p>
                                        </div>

                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">Produced</p>
                                            <p class="mt-1 text-base font-bold text-slate-900">{{ $totalProduced }}</p>
                                        </div>

                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 col-span-2 sm:col-span-1">
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">Ingredients</p>
                                            <p class="mt-1 text-base font-bold text-slate-900">{{ $combinedIngredients->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </button>

                            <div x-cloak x-show="open" class="border-t border-slate-200 bg-slate-50">
                                <div class="p-4 space-y-4">
                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <h4 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-400">
                                            Total Ingredients Used for {{ $productName }}
                                        </h4>

                                        @if($combinedIngredients->count() > 0)
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                @foreach($combinedIngredients as $ingredient)
                                                    <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                                        {{ $ingredient['ingredient_name'] }}: {{ number_format((float) $ingredient['qty'], 3) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="mt-3 text-sm text-slate-500">No ingredient records found for this product.</p>
                                        @endif
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                                        <div class="border-b border-slate-200 bg-slate-100 px-4 py-3">
                                            <h4 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">
                                                Batch Details
                                            </h4>
                                        </div>

                                        <div class="overflow-x-auto">
                                            <table class="min-w-full text-sm">
                                                <thead class="bg-white text-slate-600">
                                                    <tr>
                                                        <th class="px-4 py-3 text-left font-semibold">Date</th>
                                                        <th class="px-4 py-3 text-left font-semibold">User</th>
                                                        <th class="px-4 py-3 text-left font-semibold">Qty</th>
                                                        <th class="px-4 py-3 text-left font-semibold">Ingredients Used</th>
                                                        <th class="px-4 py-3 text-left font-semibold">Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200">
                                                    @foreach($batches as $batch)
                                                        <tr class="bg-white hover:bg-slate-50 transition">
                                                            <td class="px-4 py-3 text-slate-700 whitespace-nowrap">
                                                                {{ optional($batch['created_at'])->format('M d, Y h:i A') }}
                                                            </td>

                                                            <td class="px-4 py-3 font-medium text-slate-900 whitespace-nowrap">
                                                                {{ $batch['user_name'] }}
                                                            </td>

                                                            <td class="px-4 py-3 whitespace-nowrap">
                                                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                                                    {{ $batch['produced_qty'] > 0 ? $batch['produced_qty'] : '-' }}
                                                                </span>
                                                            </td>

                                                            <td class="px-4 py-3">
                                                                <div class="flex flex-wrap gap-2">
                                                                    @foreach(collect($batch['ingredient_items'] ?? [])->take(4) as $ingredientItem)
                                                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                                                                            {{ $ingredientItem['ingredient_name'] }}: {{ number_format((float) $ingredientItem['qty'], 3) }}
                                                                        </span>
                                                                    @endforeach

                                                                    @if(collect($batch['ingredient_items'] ?? [])->count() > 4)
                                                                        <span class="inline-flex items-center rounded-full bg-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                                                                            +{{ collect($batch['ingredient_items'] ?? [])->count() - 4 }} more
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </td>

                                                            <td class="px-4 py-3 text-slate-700">
                                                                {{ $batch['remarks'] ?: '-' }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <p class="font-semibold text-emerald-700">No kitchen production history found.</p>
                            <p class="mt-1 text-sm text-emerald-600">
                                Production batches will appear here once kitchen production is recorded.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>