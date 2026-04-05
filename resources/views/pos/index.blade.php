<x-app-layout>
    <div class="min-h-screen bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Cashier POS</h1>
                <p class="text-sm text-gray-500 mt-1">Process customer orders and payments</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <!-- MENU -->
                <div class="lg:col-span-3 bg-white rounded-2xl shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Menu Items</h2>
                        <span class="text-sm text-gray-500">{{ $products->count() }} item(s)</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach($products as $product)
                            @php
                                $stockMeta = $productStockMeta[$product->id] ?? ['status' => 'available', 'max_qty' => null, 'message' => 'Available'];
                                $isOut = $stockMeta['status'] === 'out';
                                $isLow = $stockMeta['status'] === 'low';
                            @endphp

                            <button
                                type="button"
                                onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})"
                                class="border rounded-xl p-5 text-left transition {{ $isOut ? 'border-red-300 bg-red-50 opacity-70 cursor-not-allowed' : ($isLow ? 'border-yellow-300 bg-yellow-50 hover:shadow-md' : 'border-gray-200 bg-white hover:bg-blue-50 hover:border-blue-400 hover:shadow-md') }}"
                                {{ $isOut ? 'disabled' : '' }}
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="font-semibold text-gray-800 text-lg leading-tight">
                                            {{ $product->name }}
                                        </div>

                                        <div class="text-sm text-gray-500 mt-1">
                                            {{ $product->category ?? 'No category' }}
                                        </div>
                                    </div>

                                    @if($stockMeta['status'] === 'out')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Out
                                        </span>
                                    @elseif($stockMeta['status'] === 'low')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Low
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            OK
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4 text-blue-600 font-bold text-2xl">
                                    ₱{{ number_format($product->price, 2) }}
                                </div>

                                <div class="mt-3 text-xs {{ $isOut ? 'text-red-600' : ($isLow ? 'text-yellow-700' : 'text-gray-400') }}">
                                    {{ $stockMeta['message'] }}
                                    @if(!is_null($stockMeta['max_qty']))
                                        — Can make {{ $stockMeta['max_qty'] }} order{{ $stockMeta['max_qty'] == 1 ? '' : 's' }}
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- CART -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Current Order</h2>

                    <div id="cartWarning" class="hidden mb-4 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-800"></div>

                    <div id="cart" class="space-y-3 mb-6 min-h-[180px]">
                        <div class="text-center text-gray-400 py-10">🛒 No items yet</div>
                    </div>

                    <div class="border-t pt-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium text-lg">Total</span>
                            <span id="total" class="text-green-600 font-bold text-2xl">₱0.00</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium text-lg">Change</span>
                            <span id="change" class="text-blue-600 font-bold text-2xl">₱0.00</span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                            <select id="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="card">Card</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                            <input
                                type="number"
                                step="0.01"
                                id="amount_paid"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                placeholder="Enter amount paid"
                            >
                        </div>

                        <button
                            id="checkoutBtn"
                            type="button"
                            onclick="checkout()"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl transition"
                        >
                            Checkout
                        </button>

                        <button
                            type="button"
                            onclick="clearCart()"
                            class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-3 rounded-xl transition"
                        >
                            Clear Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let isSubmitting = false;
        const productStockMeta = @json($productStockMeta);

        function peso(value) {
            return '₱' + Number(value).toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function getTotal() {
            return cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        }

        function getAmountPaid() {
            return parseFloat(document.getElementById('amount_paid').value) || 0;
        }

        function getProductMeta(productId) {
            return productStockMeta[productId] || { status: 'available', max_qty: null, message: 'Available' };
        }

        function showCartWarning(message = '') {
            const el = document.getElementById('cartWarning');

            if (!message) {
                el.classList.add('hidden');
                el.innerText = '';
                return;
            }

            el.innerText = message;
            el.classList.remove('hidden');
        }

        function cartHasStockIssue() {
            for (const item of cart) {
                const meta = getProductMeta(item.product_id);

                if (meta.status === 'out') {
                    return `${item.name} is currently out of stock.`;
                }

                if (meta.max_qty !== null && item.qty > meta.max_qty) {
                    return `${item.name} exceeds available stock. Maximum allowed is ${meta.max_qty}.`;
                }
            }

            return null;
        }

        function updateCheckoutState() {
            const total = getTotal();
            const paid = getAmountPaid();
            const btn = document.getElementById('checkoutBtn');
            const stockIssue = cartHasStockIssue();

            if (stockIssue) {
                showCartWarning(stockIssue);
            } else {
                showCartWarning('');
            }

            if (isSubmitting || cart.length === 0 || paid < total || stockIssue) {
                btn.disabled = true;
                btn.className = 'w-full bg-gray-300 text-gray-500 font-semibold py-3 rounded-xl cursor-not-allowed';
                btn.innerText = isSubmitting ? 'Processing...' : 'Checkout';
            } else {
                btn.disabled = false;
                btn.className = 'w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl transition';
                btn.innerText = 'Checkout';
            }
        }

        function addToCart(id, name, price) {
            const meta = getProductMeta(id);

            if (meta.status === 'out') {
                alert(`${name} is out of stock and cannot be added.`);
                return;
            }

            let item = cart.find(i => i.product_id === id);

            if (item) {
                const nextQty = item.qty + 1;

                if (meta.max_qty !== null && nextQty > meta.max_qty) {
                    alert(`${name} cannot exceed ${meta.max_qty} order(s) based on available ingredient stock.`);
                    return;
                }

                item.qty = nextQty;
            } else {
                if (meta.max_qty !== null && meta.max_qty < 1) {
                    alert(`${name} is out of stock and cannot be added.`);
                    return;
                }

                cart.push({
                    product_id: id,
                    name: name,
                    price: parseFloat(price),
                    qty: 1
                });
            }

            renderCart();
            document.getElementById('amount_paid').focus();
        }

        function changeQty(id, delta) {
            let item = cart.find(i => i.product_id === id);
            if (!item) return;

            const meta = getProductMeta(id);
            const nextQty = item.qty + delta;

            if (nextQty <= 0) {
                cart = cart.filter(i => i.product_id !== id);
                renderCart();
                return;
            }

            if (meta.max_qty !== null && nextQty > meta.max_qty) {
                alert(`${item.name} cannot exceed ${meta.max_qty} order(s) based on available ingredient stock.`);
                return;
            }

            item.qty = nextQty;
            renderCart();
        }

        function clearCart() {
            cart = [];
            document.getElementById('amount_paid').value = '';
            renderCart();
        }

        function renderCart() {
            let cartEl = document.getElementById('cart');
            let total = 0;

            if (cart.length === 0) {
                cartEl.innerHTML = `<div class="text-center text-gray-400 py-10">🛒 No items yet</div>`;
                document.getElementById('total').innerText = peso(0);
                document.getElementById('change').innerText = peso(0);
                showCartWarning('');
                updateCheckoutState();
                return;
            }

            let html = '';

            cart.forEach(item => {
                let lineTotal = item.qty * item.price;
                total += lineTotal;

                const meta = getProductMeta(item.product_id);
                const stockNote = meta.max_qty !== null
                    ? `<div class="text-xs ${meta.status === 'low' ? 'text-yellow-700' : 'text-gray-400'} mt-1">Max allowed: ${meta.max_qty}</div>`
                    : '';

                html += `
                    <div class="border border-gray-200 rounded-xl p-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold text-gray-800">${item.name}</div>
                                <div class="text-sm text-gray-500">${peso(item.price)} each</div>
                                ${stockNote}
                            </div>
                            <div class="font-bold text-gray-800">${peso(lineTotal)}</div>
                        </div>

                        <div class="flex items-center gap-2 mt-3">
                            <button type="button" onclick="changeQty(${item.product_id}, -1)"
                                class="px-3 py-1 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">-</button>
                            <span class="font-medium text-gray-700">${item.qty}</span>
                            <button type="button" onclick="changeQty(${item.product_id}, 1)"
                                class="px-3 py-1 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200">+</button>
                        </div>
                    </div>
                `;
            });

            cartEl.innerHTML = html;
            document.getElementById('total').innerText = peso(total);

            let paid = getAmountPaid();
            let change = Math.max(0, paid - total);
            document.getElementById('change').innerText = peso(change);

            updateCheckoutState();
        }

        async function checkout() {
            const total = getTotal();
            const paid = getAmountPaid();
            const stockIssue = cartHasStockIssue();

            if (cart.length === 0) {
                alert('Cart is empty.');
                return;
            }

            if (stockIssue) {
                alert(stockIssue);
                return;
            }

            if (paid < total) {
                alert('Insufficient payment amount.');
                return;
            }

            if (isSubmitting) {
                return;
            }

            isSubmitting = true;
            updateCheckoutState();

            try {
                const response = await fetch("{{ route('pos.checkout') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        cashier_id: {{ auth()->id() ?? 1 }},
                        payment_method: document.getElementById('payment_method').value,
                        amount_paid: paid,
                        items: cart.map(item => ({
                            product_id: item.product_id,
                            qty: item.qty
                        }))
                    })
                });

                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    throw new Error('Invalid server response.');
                }

                if (!response.ok) {
                    throw new Error(data.message || 'Checkout failed.');
                }

                if (!data.receipt_url) {
                    throw new Error('Receipt URL was not returned by the server.');
                }

                window.location.assign(data.receipt_url);

                setTimeout(() => {
                    if (window.location.href !== data.receipt_url) {
                        window.location.href = data.receipt_url;
                    }
                }, 300);
            } catch (error) {
                alert(error.message);
            } finally {
                isSubmitting = false;
                updateCheckoutState();
            }
        }

        document.getElementById('amount_paid').addEventListener('input', renderCart);

        renderCart();
    </script>
</x-app-layout>