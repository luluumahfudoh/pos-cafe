<x-app-layout>
    <div x-data="posApp()" class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-xl font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- KIRI: Katalog Menu -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Filter Kategori & Pencarian -->
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#AEB7C7]/50 flex flex-col sm:flex-row gap-3 justify-between">
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        <button @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all' ? 'bg-[#3C5AED] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                            class="px-3.5 py-1.5 rounded-xl text-sm font-semibold whitespace-nowrap transition">
                            Semua Menu
                        </button>
                        @foreach($categories as $category)
                            <button @click="selectedCategory = {{ $category->id }}"
                                :class="selectedCategory === {{ $category->id }} ? 'bg-[#3C5AED] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                                class="px-3.5 py-1.5 rounded-xl text-sm font-semibold whitespace-nowrap transition">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                    <input type="text" x-model="search" placeholder="Cari menu..." class="border-[#AEB7C7]/50 rounded-xl text-sm focus:ring-amber-500 focus:border-amber-500">
                </div>

                <!-- Grid Card Produk -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($products as $product)
                        <div x-show="(selectedCategory === 'all' || selectedCategory === {{ $product->category_id }}) && '{{ strtolower($product->name) }}'.includes(search.toLowerCase())"
                             @click="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})"
                             class="bg-white rounded-2xl border border-[#AEB7C7]/50 shadow-sm hover:shadow-md hover:border-[#3C5AED] transition cursor-pointer overflow-hidden flex flex-col justify-between group">
                            <div>
                                <div class="h-32 bg-stone-100 overflow-hidden relative">
                                    <img src="{{ $product->image ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400' }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <span class="absolute top-2 right-2 bg-stone-900/80 text-white text-xs px-2 py-0.5 rounded-lg font-medium">
                                        Stok: {{ $product->stock }}
                                    </span>
                                </div>
                                <div class="p-3.5">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#3C5AED]">{{ $product->category->name }}</span>
                                    <h3 class="font-bold text-stone-800 text-sm mt-0.5 line-clamp-1">{{ $product->name }}</h3>
                                </div>
                            </div>
                            <div class="px-3.5 pb-3.5 flex justify-between items-center">
                                <span class="font-extrabold text-stone-900 text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="w-7 h-7 rounded-lg bg-[#3C5AED]/10 text-[#3C5AED] group-hover:bg-[#3C5AED] group-hover:text-white flex items-center justify-center font-bold text-lg transition">+</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- KANAN: Keranjang & Checkout -->
            <div class="bg-white rounded-2xl shadow-sm border border-[#AEB7C7]/50 p-5 h-fit sticky top-20">
                <h2 class="font-bold text-lg text-stone-900 border-b border-[#AEB7C7]/50 pb-3 flex justify-between items-center">
                    <span>Pesanan Saat Ini</span>
                    <button type="button" @click="cart = []" x-show="cart.length > 0" class="text-xs text-red-500 hover:underline font-normal">Kosongkan</button>
                </h2>

                <!-- List Item Keranjang -->
                <div class="divide-y divide-stone-100 max-h-72 overflow-y-auto my-3">
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div class="py-3 flex justify-between items-center gap-2">
                            <div class="flex-1">
                                <p class="font-semibold text-sm text-stone-800" x-text="item.name"></p>
                                <p class="text-xs text-stone-500" x-text="'Rp ' + formatNumber(item.price)"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="decreaseQty(index)" class="w-6 h-6 rounded-md bg-stone-100 hover:bg-stone-200 font-bold text-stone-700">-</button>
                                <span class="text-sm font-bold w-5 text-center" x-text="item.qty"></span>
                                <button type="button" @click="increaseQty(index)" class="w-6 h-6 rounded-md bg-[#3C5AED]/15 hover:bg-[#3C5AED]/25 font-bold text-[#3C5AED]">+</button>
                            </div>
                            <div class="text-right w-20">
                                <p class="text-sm font-bold text-stone-900" x-text="formatNumber(item.price * item.qty)"></p>
                            </div>
                        </div>
                    </template>

                    <div x-show="cart.length === 0" class="py-10 text-center text-stone-400 text-sm">
                        Klik menu di sebelah kiri untuk menambahkan ke pesanan.
                    </div>
                </div>

                <!-- Form Pembayaran -->
                <form method="POST" action="{{ route('pos.store') }}" class="border-t border-[#AEB7C7]/50 pt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="cart" :value="JSON.stringify(cart)">

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Pelanggan / No. Meja</label>
                        <input type="text" name="customer_name" required placeholder="Contoh: Budi - Meja 4" class="w-full border-[#AEB7C7]/50 rounded-xl text-sm focus:ring-amber-500 focus:border-amber-500">
                    </div>

                    <div class="bg-stone-50 p-3.5 rounded-xl space-y-1.5">
                        <div class="flex justify-between text-sm text-stone-600">
                            <span>Total Tagihan</span>
                            <span class="font-extrabold text-lg text-stone-900" x-text="'Rp ' + formatNumber(totalPrice())"></span>
                        </div>
                        <div class="flex justify-between text-sm text-stone-600">
                            <span>Kembalian</span>
                            <span class="font-bold" :class="changeAmount() < 0 ? 'text-red-500' : 'text-emerald-600'" x-text="'Rp ' + formatNumber(Math.max(0, changeAmount()))"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Uang Dibayar (Rp)</label>
                        <input type="number" name="pay_amount" x-model.number="payAmount" required min="0" placeholder="Masukkan nominal tunai" class="w-full border-[#AEB7C7]/50 rounded-xl text-sm font-bold focus:ring-amber-500 focus:border-amber-500">
                    </div>

                    <button type="submit" :disabled="cart.length === 0 || payAmount < totalPrice()"
                        class="w-full py-3 rounded-xl font-bold text-sm transition shadow-sm disabled:opacity-40 disabled:cursor-not-allowed bg-[#3C5AED] hover:bg-[#2F4AD4] text-white">
                        Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function posApp() {
            return {
                selectedCategory: 'all',
                search: '',
                cart: [],
                payAmount: 0,
                addToCart(id, name, price, maxStock) {
                    let found = this.cart.find(i => i.id === id);
                    if (found) {
                        if (found.qty < maxStock) {
                            found.qty++;
                        } else {
                            alert('Stok maksimal tercapai!');
                        }
                    } else {
                        this.cart.push({ id, name, price, qty: 1, maxStock });
                    }
                },
                increaseQty(index) {
                    if (this.cart[index].qty < this.cart[index].maxStock) {
                        this.cart[index].qty++;
                    }
                },
                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.cart.splice(index, 1);
                    }
                },
                totalPrice() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },
                changeAmount() {
                    return this.payAmount - this.totalPrice();
                },
                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(num);
                }
            }
        }
    </script>
</x-app-layout>