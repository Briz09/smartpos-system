<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl">Products</h2>

            <div class="flex gap-2">
                @if(Route::has('kitchen-production.create'))
                    <a href="{{ route('kitchen-production.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded">
                        Kitchen Production
                    </a>
                @endif

                <a href="{{ route('products.create') }}"
                   class="px-4 py-2 bg-gray-800 text-white rounded">
                    + Add Product
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded shadow">
            <form method="GET" class="mb-4 flex gap-2">
                <input name="q" value="{{ request('q') }}"
                       placeholder="Search product..."
                       class="w-full rounded border-gray-300">
                <button class="px-4 bg-gray-800 text-white rounded">Search</button>
            </form>

            <table class="w-full text-sm border">
                <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Name</th>
                    <th class="p-2">Category</th>
                    <th class="p-2">Price</th>
                    <th class="p-2">Stock</th>
                    <th class="p-2">Status</th>
                    <th class="p-2 text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($products as $product)
                    @php
                        $stockQty = (int) ($product->stock_qty ?? 0);
                    @endphp

                    <tr class="border-t">
                        <td class="p-2">{{ $product->name }}</td>
                        <td class="p-2">{{ $product->category ?? '—' }}</td>
                        <td class="p-2">₱{{ number_format($product->price, 2) }}</td>
                        <td class="p-2">{{ $stockQty }} portion{{ $stockQty == 1 ? '' : 's' }}</td>
                        <td class="p-2">
                            <div class="flex flex-col items-center gap-1">
                                @if($stockQty <= 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Out of Stock
                                    </span>
                                @elseif($stockQty <= 3)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                        Low Stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Good
                                    </span>
                                @endif

                                @if($product->is_active)
                                    <span class="text-green-600 text-xs">Active</span>
                                @else
                                    <span class="text-red-600 text-xs">Inactive</span>
                                @endif
                            </div>
                        </td>

                        <td class="p-2 text-right whitespace-nowrap">
                            @if(Route::has('kitchen-production.create'))
                                <a href="{{ route('kitchen-production.create', ['product_id' => $product->id]) }}"
                                   class="px-3 py-1 bg-blue-600 text-white rounded">
                                    Produce
                                </a>
                            @endif

                            <a href="{{ route('products.edit', $product) }}"
                               class="px-3 py-1 bg-indigo-600 text-white rounded">
                                Edit
                            </a>

                            <a href="{{ route('recipes.index', $product) }}"
                               class="px-3 py-1 bg-gray-800 text-white rounded">
                                Recipe
                            </a>

                            <form action="{{ route('products.destroy', $product) }}"
                                  method="POST" class="inline-block"
                                  onsubmit="return confirm('Delete product?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-600 text-white rounded">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>