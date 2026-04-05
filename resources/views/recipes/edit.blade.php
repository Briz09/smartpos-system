<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Ingredient
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('ingredients.update', $ingredient) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input name="name" value="{{ old('name', $ingredient->name) }}"
                               class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                        @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Unit</label>
                        <select name="unit"
                                class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="g" @selected(old('unit', $ingredient->unit) === 'g')>Grams (g)</option>
                            <option value="ml" @selected(old('unit', $ingredient->unit) === 'ml')>Milliliters (ml)</option>
                            <option value="pcs" @selected(old('unit', $ingredient->unit) === 'pcs')>Pieces (pcs)</option>
                        </select>
                        @error('unit') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">Current Stock</label>
                            <input type="number" step="0.001" min="0"
                                   name="current_stock" value="{{ old('current_stock', $ingredient->current_stock) }}"
                                   class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                            @error('current_stock') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Threshold Level</label>
                            <input type="number" step="0.001" min="0"
                                   name="threshold_level" value="{{ old('threshold_level', $ingredient->threshold_level) }}"
                                   class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                            @error('threshold_level') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            Update
                        </button>
                        <a href="{{ route('ingredients.index') }}"
                           class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
