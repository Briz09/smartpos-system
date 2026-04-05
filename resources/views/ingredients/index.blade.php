<x-app-layout>
    <div class="min-h-screen bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Ingredients</h1>
                    <p class="text-sm text-gray-500 mt-1">Manage ingredient records and stock levels</p>
                </div>

                <a href="{{ route('ingredients.create') }}"
                   class="inline-flex items-center justify-center bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl transition">
                    Add Ingredient
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-xl bg-green-100 border border-green-200 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-xl bg-red-100 border border-red-200 text-red-800 px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                    <h2 class="text-xl font-semibold text-gray-800">Ingredient List</h2>

                    <form method="GET" action="{{ route('ingredients.index') }}" class="flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search ingredients..."
                            class="border border-gray-300 rounded-xl px-4 py-2 w-64"
                        >
                        <button
                            type="submit"
                            class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl transition"
                        >
                            Search
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Name</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Unit</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Current Stock</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Threshold Level</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b">Status</th>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-b text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ingredients as $ingredient)
                                @php
                                    $stock = (float) $ingredient->current_stock;
                                    $threshold = (float) ($ingredient->threshold_level ?? 0);
                                    $criticalThreshold = max(1, $threshold / 2);
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 border-b font-medium text-gray-800">
                                        {{ $ingredient->name }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-gray-700">
                                        {{ strtoupper($ingredient->unit) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-gray-800">
                                        {{ number_format($stock, 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b text-gray-700">
                                        {{ number_format($threshold, 3) }}
                                    </td>

                                    <td class="px-4 py-3 border-b">
                                        @if($stock <= 0)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Out of Stock
                                            </span>
                                        @elseif($threshold > 0 && $stock <= $criticalThreshold)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Critical
                                            </span>
                                        @elseif($threshold > 0 && $stock <= $threshold)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                                Low
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Good
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 border-b">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('ingredients.edit', $ingredient) }}"
                                               class="px-3 py-1.5 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 text-sm font-medium">
                                                Edit
                                            </a>

                                            <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this ingredient?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 text-sm font-medium">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        No ingredients found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $ingredients->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>