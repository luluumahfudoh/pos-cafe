<x-app-layout>
    <div class="py-8 max-w-md mx-auto px-4">
        @if(session('success'))
            <div class="mb-4 p-3.5 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm font-medium text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-2xl shadow-md border border-stone-200 space-y-4">
            <div class="text-center border-b border-dashed border-stone-300 pb-4">
                <h1 class="font-extrabold text-xl tracking-wide text-stone-900">ALONICA CAFÉ</h1>
                <p class="text-xs text-stone-500 mt-1">Struk Pembayaran Resmi</p>
                <p class="font-mono text-xs font-bold text-stone-700 mt-2">{{ $order->invoice_code }}</p>
            </div>

            <div class="text-xs text-stone-600 space-y-1 border-b border-dashed border-stone-300 pb-3">
                <div class="flex justify-between"><span>Tanggal:</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
                <div class="flex justify-between"><span>Kasir:</span><span>{{ $order->user->name }}</span></div>
                <div class="flex justify-between"><span>Pelanggan:</span><span class="font-semibold">{{ $order->customer_name }}</span></div>
            </div>

            <div class="space-y-2 border-b border-dashed border-stone-300 pb-3 text-sm">
                @foreach($order->items as $item)
                <div class="flex justify-between">
                    <div>
                        <p class="font-semibold text-stone-800">{{ $item->product->name }}</p>
                        <p class="text-xs text-stone-500">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-semibold text-stone-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="space-y-1 text-sm">
                <div class="flex justify-between font-bold text-base text-stone-900">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Tunai</span>
                    <span>Rp {{ number_format($order->pay_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-emerald-600 font-bold">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="pt-4 flex gap-2 print:hidden">
                <button onclick="window.print()" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 rounded-xl text-sm">Cetak Struk</button>
                <a href="{{ route('pos.index') }}" class="flex-1 bg-[#3C5AED] hover:bg-[#2F4AD4] text-white font-bold py-2.5 rounded-xl text-sm text-center">Transaksi Baru</a>
            </div>
        </div>
    </div>
</x-app-layout>