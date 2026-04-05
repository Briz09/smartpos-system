<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Ingredient
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('ingredients.update', $ingredient) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input
                            name="name"
                            value="{{ old('name', $ingredient->name) }}"
                            class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Unit</label>
                        <select
                            name="unit"
                            class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="g" @selected(old('unit', $ingredient->unit) === 'g')>Grams (g)</option>
                            <option value="ml" @selected(old('unit', $ingredient->unit) === 'ml')>Milliliters (ml)</option>
                            <option value="pcs" @selected(old('unit', $ingredient->unit) === 'pcs')>Pieces (pcs)</option>
                        </select>
                        @error('unit')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">Current Stock</label>
                            <input
                                id="current_stock"
                                type="number"
                                step="0.001"
                                min="0"
                                name="current_stock"
                                value="{{ old('current_stock', $ingredient->current_stock) }}"
                                class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            @error('current_stock')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Threshold Level</label>
                            <input
                                type="number"
                                step="0.001"
                                min="0"
                                name="threshold_level"
                                value="{{ old('threshold_level', $ingredient->threshold_level) }}"
                                class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            @error('threshold_level')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div id="reason_container" class="hidden">
                        <label class="block text-sm font-medium text-red-600">
                            Reason for Stock Adjustment *
                        </label>

                        <select
                            name="reason"
                            id="reason"
                            class="mt-1 w-full rounded-md border-red-300 focus:border-red-500 focus:ring-red-500"
                        >
                            <option value="">Select reason...</option>
                            <option value="Stock recount" {{ old('reason') === 'Stock recount' ? 'selected' : '' }}>Stock recount</option>
                            <option value="Spoilage" {{ old('reason') === 'Spoilage' ? 'selected' : '' }}>Spoilage</option>
                            <option value="Damaged item" {{ old('reason') === 'Damaged item' ? 'selected' : '' }}>Damaged item</option>
                            <option value="Manual correction" {{ old('reason') === 'Manual correction' ? 'selected' : '' }}>Manual correction</option>
                            <option value="Other" {{ old('reason') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>

                        @error('reason')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                        <p class="text-xs text-gray-500 mt-1">
                            Required when changing stock value.
                        </p>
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

    <script>
        const originalStock = {{ (float) $ingredient->current_stock }};
        const stockInput = document.getElementById('current_stock');
        const reasonContainer = document.getElementById('reason_container');
        const reasonSelect = document.getElementById('reason');

        function checkStockChange() {
            const currentValue = parseFloat(stockInput.value || 0);

            if (currentValue !== originalStock) {
                reasonContainer.classList.remove('hidden');
                reasonSelect.setAttribute('required', 'required');
            } else {
                reasonContainer.classList.add('hidden');
                reasonSelect.removeAttribute('required');
            }
        }

        stockInput.addEventListener('input', checkStockChange);

        checkStockChange();
    </script>
</x-app-layout>