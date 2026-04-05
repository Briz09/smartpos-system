<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Stock In</h1>
                <p class="text-sm text-gray-500">Add inventory to an ingredient item.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                    <ul class="list-disc ps-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow rounded-2xl p-6">
                <form method="POST" action="{{ route('stock-in.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="ingredient_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Ingredient
                        </label>
                        <select
                            id="ingredient_id"
                            name="ingredient_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required
                        >
                            <option value="">Select ingredient</option>
                            @foreach($ingredients as $ingredient)
                                <option
                                    value="{{ $ingredient->id }}"
                                    {{ (string) old('ingredient_id', $selectedIngredientId) === (string) $ingredient->id ? 'selected' : '' }}
                                >
                                    {{ $ingredient->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="qty" class="block text-sm font-medium text-gray-700 mb-1">
                            Quantity to Add
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            id="qty"
                            name="qty"
                            value="{{ old('qty') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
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
                            id="remarks"
                            name="remarks"
                            value="{{ old('remarks') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Optional remarks"
                        >
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-white font-medium hover:bg-blue-700"
                        >
                            Save Stock In
                        </button>

                        <a
                            href="{{ route('ingredients.index') }}"
                            class="inline-flex items-center justify-center rounded-lg bg-gray-200 px-4 py-2 text-gray-800 font-medium hover:bg-gray-300"
                        >
                            Back to Ingredients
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