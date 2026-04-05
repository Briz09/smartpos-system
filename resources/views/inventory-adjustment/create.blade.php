<x-app-layout>
    <div class="min-h-screen bg-gray-100">
        <div class="max-w-3xl mx-auto px-6 py-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Inventory Adjustment</h1>
                <p class="text-sm text-gray-500 mt-1">Manually correct ingredient stock and record the adjustment</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-100 border border-red-200 text-red-800 px-4 py-3">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow p-6">
                <form method="POST" action="{{ route('inventory-adjustment.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="ingredient_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Ingredient
                        </label>
                        <select
                            name="ingredient_id"
                            id="ingredient_id"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            required
                        >
                            <option value="">Select ingredient</option>
                            @foreach($ingredients as $ingredient)
                                <option
                                    value="{{ $ingredient->id }}"
                                    {{ (string) old('ingredient_id', $selectedIngredientId ?? '') === (string) $ingredient->id ? 'selected' : '' }}
                                >
                                    {{ $ingredient->name }} ({{ number_format($ingredient->current_stock, 3) }} {{ $ingredient->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="adjustment_type" class="block text-sm font-medium text-gray-700 mb-1">
                            Adjustment Type
                        </label>
                        <select
                            name="adjustment_type"
                            id="adjustment_type"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            required
                        >
                            <option value="">Select type</option>
                            <option value="add" {{ old('adjustment_type') === 'add' ? 'selected' : '' }}>Add Stock</option>
                            <option value="deduct" {{ old('adjustment_type') === 'deduct' ? 'selected' : '' }}>Deduct Stock</option>
                            <option value="set" {{ old('adjustment_type') === 'set' ? 'selected' : '' }}>Set Exact Stock</option>
                        </select>
                    </div>

                    <div>
                        <label for="qty" class="block text-sm font-medium text-gray-700 mb-1">
                            Quantity
                        </label>
                        <input
                            type="number"
                            step="0.001"
                            min="0.001"
                            name="qty"
                            id="qty"
                            value="{{ old('qty') }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            placeholder="Enter quantity"
                            required
                        >
                    </div>

                    <div>
                        <label for="remarks" class="block text-sm font-medium text-gray-700 mb-1">
                            Remarks
                        </label>
                        <input
                            type="text"
                            name="remarks"
                            id="remarks"
                            value="{{ old('remarks') }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2"
                            placeholder="e.g. Damaged stock, recount correction"
                            required
                        >
                    </div>

                    <div class="flex gap-3">
                        <button
                            type="submit"
                            class="bg-yellow-600 hover:bg-yellow-700 text-white font-medium px-5 py-2 rounded-xl transition"
                        >
                            Save Adjustment
                        </button>

                        <a
                            href="{{ route('ingredients.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-5 py-2 rounded-xl transition"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ingredientSelect = document.getElementById('ingredient_id');
            const qtyInput = document.getElementById('qty');

            if (ingredientSelect && qtyInput && ingredientSelect.value !== '') {
                qtyInput.focus();
                qtyInput.select();
            }
        });
    </script>
</x-app-layout>