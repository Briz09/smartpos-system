<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Recipe Builder
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Product: <span class="font-medium">{{ $product->name }}</span>
                </p>
            </div>

            <a href="{{ route('products.index') }}"
               class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                Back to Products
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-semibold mb-4">Add Ingredient to Recipe</h3>

                <form method="POST" action="{{ route('recipes.store', $product) }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium">Ingredient</label>
                        <select name="ingredient_id" class="mt-1 w-full rounded-md border-gray-300">
                            @foreach($ingredients as $ing)
                                <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }})</option>
                            @endforeach
                        </select>
                        @error('ingredient_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Qty Needed (per 1 product)</label>
                        <input type="number" step="0.001" min="0.001" name="qty_needed" value="{{ old('qty_needed') }}"
                               class="mt-1 w-full rounded-md border-gray-300" />
                        @error('qty_needed') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-end">
                        <button class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            Add
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Current Recipe Items</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                        <tr class="text-left border-b">
                            <th class="py-2">Ingredient</th>
                            <th class="py-2">Unit</th>
                            <th class="py-2">Qty Needed</th>
                            <th class="py-2 text-right">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($product->recipes as $recipe)
                            <tr class="border-b">
                                <td class="py-2 font-medium">{{ $recipe->ingredient->name }}</td>
                                <td class="py-2 uppercase">{{ $recipe->ingredient->unit }}</td>
                                <td class="py-2">{{ number_format((float)$recipe->qty_needed, 3) }}</td>
                                <td class="py-2 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                          class="inline-block"
                                          onsubmit="return confirm('Remove this ingredient from recipe?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-500">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500">
                                    No recipe items yet.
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
