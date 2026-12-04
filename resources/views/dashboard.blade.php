<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-[#3C5AED] to-[#2B44C9] rounded-2xl p-6 text-white flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-lg">
            <div>
                <h1 class="text-2xl font-bold">Halo, Alonicas Admin!</h1>                <p class="text-white/85 text-sm mt-1">Siap melayani pelanggan hari ini? Pantau ringkasan penjualan & stok menu secara real-time.</p>
            </div>
            <a href="{{ route('pos.index') }}" class="bg-white hover:bg-[#F7F7F8] text-[#3C5AED] font-bold px-5 py-2.5 rounded-xl shadow transition">
                + Buka Mesin Kasir
            </a>
        </div>

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#AEB7C7]/40">
                <p class="text-sm font-medium text-stone-500">Omzet Hari Ini</p>
                <p class="text-3xl font-extrabold text-stone-900 mt-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#AEB7C7]/40">
                <p class="text-sm font-medium text-stone-500">Transaksi Hari Ini</p>
                <p class="text-3xl font-extrabold text-[#3C5AED] mt-2">{{ $todayOrders }} <span class="text-base font-normal text-stone-500">Nota</span></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#AEB7C7]/40">
                <p class="text-sm font-medium text-stone-500">Total Varian Menu</p>
                <p class="text-3xl font-extrabold text-stone-900 mt-2">{{ $totalProducts }} <span class="text-base font-normal text-stone-500">Menu</span></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Transaksi Terbaru -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-[#AEB7C7]/40 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold text-lg text-stone-800">5 Transaksi Terakhir</h2>
                    <a href="{{ route('orders.index') }}" class="text-sm text-[#3C5AED] hover:underline font-medium">Lihat Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 rounded-l-lg">Invoice</th>
                                <th class="px-4 py-3">Pelanggan</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3 rounded-r-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3 font-mono font-semibold text-stone-800">{{ $order->invoice_code }}</td>
                                <td class="px-4 py-3">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3 font-bold text-emerald-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('orders.show', $order->id) }}" class="text-[#3C5AED] hover:underline font-medium">Struk</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-stone-400">Belum ada transaksi hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Peringatan Stok Menipis -->
            <div class="bg-white rounded-2xl shadow-sm border border-[#AEB7C7]/40 p-6">
                <h2 class="font-bold text-lg text-stone-800 mb-4">Stok Menipis (&le; 5)</h2>
                <div class="space-y-3">
                    @forelse($lowStockProducts as $item)
                        <div class="flex justify-between items-center p-3 bg-red-50 border border-red-100 rounded-xl">
                            <div>
                                <p class="font-semibold text-stone-800 text-sm">{{ $item->name }}</p>
                                <p class="text-xs text-stone-500">{{ $item->category->name }}</p>
                            </div>
                            <span class="px-2.5 py-1 bg-red-600 text-white text-xs font-bold rounded-lg">Sisa {{ $item->stock }}</span>
                        </div>
                    @empty
                        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm text-center">
                            Semua stok menu dalam kondisi aman!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>