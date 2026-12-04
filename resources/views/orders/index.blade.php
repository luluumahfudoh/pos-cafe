<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
            <div class="p-6 border-b border-stone-100">
                <h2 class="font-bold text-lg text-stone-900">Riwayat Transaksi Penjualan</h2>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3.5">No. Invoice</th>
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5">Pelanggan</th>
                        <th class="px-6 py-3.5">Kasir</th>
                        <th class="px-6 py-3.5">Total Belanja</th>
                        <th class="px-6 py-3.5 text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($orders as $order)
                    <tr>
                        <td class="px-6 py-4 font-mono font-bold text-stone-800">{{ $order->invoice_code }}</td>
                        <td class="px-6 py-4 text-stone-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4 font-medium">{{ $order->customer_name }}</td>
                        <td class="px-6 py-4 text-stone-600">{{ $order->user->name }}</td>
                        <td class="px-6 py-4 font-bold text-emerald-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('orders.show', $order->id) }}" class="bg-[#3C5AED]/10 text-[#3C5AED] hover:bg-[#3C5AED]/20 px-3 py-1.5 rounded-lg text-xs font-bold">Lihat Struk</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>