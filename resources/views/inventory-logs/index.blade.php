<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Inventory Logs</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Track raw ingredient stock movements only.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a
                        href="{{ route('kitchen-production.history') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                    >
                        Kitchen Production History
                    </a>

                    <a
                        href="{{ route('inventory-logs.export.csv', request()->query()) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition"
                    >
                        Export CSV
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                        <h2 class="text-xl font-semibold text-slate-900">Filter Inventory Logs</h2>
                    </div>

                    <form method="GET" action="{{ route('inventory-logs.index') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Search</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search logs..."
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
                            <label class="mb-1 block text-sm font-medium text-slate-700">Ingredient</label>
                            <select name="ingredient_id" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Ingredients</option>
                                @foreach($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}" {{ (string) $ingredientId === (string) $ingredient->id ? 'selected' : '' }}>
                                        {{ $ingredient->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Movement Type</label>
                            <select name="movement_type" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Movements</option>
                                <option value="IN" {{ $movementType === 'IN' ? 'selected' : '' }}>IN</option>
                                <option value="OUT" {{ $movementType === 'OUT' ? 'selected' : '' }}>OUT</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Reference Type</label>
                            <select name="reference_type" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All References</option>
                                <option value="PRODUCTION" {{ $referenceType === 'PRODUCTION' ? 'selected' : '' }}>Production</option>
                                <option value="STOCK_IN" {{ $referenceType === 'STOCK_IN' ? 'selected' : '' }}>Stock In</option>
                                <option value="ADJUSTMENT" {{ $referenceType === 'ADJUSTMENT' ? 'selected' : '' }}>Adjustment</option>
                                <option value="SALE" {{ $referenceType === 'SALE' ? 'selected' : '' }}>Sale</option>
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

                        <div class="md:col-span-2 xl:col-span-3 flex flex-wrap gap-2 pt-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition"
                            >
                                Apply Filters
                            </button>

                            <a
                                href="{{ route('inventory-logs.index') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                            >
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                    <h2 class="text-xl font-semibold text-slate-900">Raw Ingredient Movement History</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full overflow-hidden rounded-2xl border border-slate-200 text-sm">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Date</th>
                                <th class="px-4 py-3 text-left font-semibold">User</th>
                                <th class="px-4 py-3 text-left font-semibold">Ingredient</th>
                                <th class="px-4 py-3 text-left font-semibold">Movement</th>
                                <th class="px-4 py-3 text-left font-semibold">Quantity</th>
                                <th class="px-4 py-3 text-left font-semibold">Reference Type</th>
                                <th class="px-4 py-3 text-left font-semibold">Reference ID</th>
                                <th class="px-4 py-3 text-left font-semibold">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($logs as $log)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->created_at->format('M d, Y h:i A') }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-slate-800">
                                        {{ $log->user->name ?? 'System / Unknown' }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-slate-800">
                                        {{ $log->ingredient->name ?? $log->ingredient_name ?? 'Deleted Ingredient' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($log->movement_type === 'OUT')
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                OUT
                                            </span>
                                        @elseif($log->movement_type === 'IN')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                IN
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                                {{ $log->movement_type }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-slate-800">
                                        {{ number_format((float) $log->qty, 3) }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ ucfirst(strtolower((string) $log->reference_type)) }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->reference_id ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $log->remarks ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                        No inventory logs found.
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