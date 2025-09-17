<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mini POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .product-card { cursor: pointer; transition: all 0.1s ease-in-out; }
        .product-card:hover { transform: scale(1.03); box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); }
    </style>
</head>
<body class="bg-gray-100">

    @if(session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
             class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex h-screen" x-data="{
            cart: [],
            products: {{ $products->toJson() }},
            searchQuery: '',

            get filteredProducts() {
                if (!this.searchQuery.trim()) { return this.products; }
                return this.products.filter(p => p.name.toLowerCase().includes(this.searchQuery.toLowerCase()));
            },

            addToCart(product) {
                const existingItem = this.cart.find(item => item.id === product.id);
                if (existingItem) {
                    existingItem.qty++;
                } else {
                    this.cart.push({ id: product.id, name: product.name, price: parseFloat(product.price), qty: 1 });
                }
            },

            removeFromCart(productId) {
                this.cart = this.cart.filter(item => item.id !== productId);
            },

            updateQuantity(productId, amount) {
                const item = this.cart.find(item => item.id === productId);
                if (item) {
                    item.qty += amount;
                    if (item.qty <= 0) { this.removeFromCart(productId); }
                }
            },
            
            get total() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0).toFixed(2);
            }, // <-- NOTICE THE COMMA HERE

            // New method for processing the sale
            processSale() {
                if (this.cart.length === 0) {
                    alert('Cart is empty!');
                    return;
                }

                fetch('{{ route('sales.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({
                        cart: this.cart,
                        total: this.total
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    this.cart = []; // Clear the cart
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('There was an error processing the sale.');
                });
            } // <-- NO COMMA HERE, as it's the last item
        }">

        <div class="w-2/3 p-4 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-4">Products</h1>
            <div class="mb-4">
                <input type="text" x-model="searchQuery" placeholder="Search for products..." class="w-full px-4 py-2 border rounded-lg">
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="addToCart(product)" class="product-card bg-white p-4 rounded-lg shadow flex flex-col">
                        <img :src="`{{ asset('storage/products/') }}/${product.photo ? product.photo : 'placeholder.png'}`" :alt="product.name" class="h-40 w-full object-contain rounded-md mb-2">
                        <div class="flex-grow">
                            <h3 class="font-semibold" x-text="product.name"></h3>
                            <p class="text-gray-600" x-text="`$${parseFloat(product.price).toFixed(2)}`"></p>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">In stock: <span class="font-bold" x-text="product.stock"></span></p>
                    </div>
                </template>
                <template x-if="filteredProducts.length === 0"><p class="text-gray-500 col-span-full text-center">No products found.</p></template>
            </div>
        </div>

        <div class="w-1/3 bg-white p-6 shadow-lg flex flex-col">
            {{-- User/Auth section --}}
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Current Order</h2>
                <div>@auth <div class="flex items-center gap-4"><span class="font-semibold text-gray-700">Welcome, {{ auth()->user()->username }}</span><form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Do you want to log out?');">@csrf<button type="submit" class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-600">Logout</button></form></div> @else <a href="{{ route('login') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Login</a> @endauth</div>
            </div>
            {{-- Cart items section --}}
            <div class="space-y-4 overflow-y-auto flex-grow">
                <template x-for="item in cart" :key="item.id">
                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                        <div><p class="font-bold" x-text="item.name"></p><p class="text-sm text-gray-500" x-text="`$${item.price.toFixed(2)}`"></p></div>
                        <div class="flex items-center gap-3"><button @click="updateQuantity(item.id, -1)" class="font-bold text-lg">-</button><span x-text="item.qty" class="font-medium"></span><button @click="updateQuantity(item.id, 1)" class="font-bold text-lg">+</button></div>
                        <div class="font-semibold"><span x-text="`$${(item.price * item.qty).toFixed(2)}`"></span></div>
                    </div>
                </template>
                <div x-show="cart.length === 0" class="text-center text-gray-500 py-10"><p>Click a product to add it to the order.</p></div>
            </div>
            {{-- Total/Sale section --}}
            <div class="mt-auto pt-6 border-t">
                <div class="flex justify-between text-xl font-bold"><span>Total</span><span x-text="`$${total}`">$0.00</span></div>
                <button @click="processSale" class="w-full mt-4 bg-green-500 text-white font-bold py-3 rounded-lg hover:bg-green-600">Process Sale</button>
            </div>
        </div>
    </div>
</body>
</html>