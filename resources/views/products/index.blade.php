<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl font-medium">{{ session('success') }}</div>
        @endif

        <!-- Form Tambah Menu -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#AEB7C7]/50">
            <h2 class="font-bold text-lg text-stone-900 mb-4">Tambah Menu Baru</h2>
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                @csrf
                <select name="category_id" required class="border-[#AEB7C7]/50 rounded-xl text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="name" required placeholder="Nama Menu" class="border-[#AEB7C7]/50 rounded-xl text-sm">
                <input type="number" name="price" required placeholder="Harga (Rp)" class="border-[#AEB7C7]/50 rounded-xl text-sm">
                <input type="number" name="stock" required placeholder="Stok Awal" class="border-[#AEB7C7]/50 rounded-xl text-sm">
                <div class="flex gap-2">
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-stone-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-stone-100 file:font-semibold">
                    <button type="submit" class="bg-[#3C5AED] hover:bg-[#2F4AD4] text-white font-bold px-4 py-2 rounded-xl text-sm whitespace-nowrap">+ Tambah</button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Menu -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#AEB7C7]/50 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3.5">Menu</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Harga</th>
                        <th class="px-6 py-3.5">Update Stok Cepat</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4 flex items-center gap-3">
                            <img src="{{ $product->image ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=200' }}" class="w-11 h-11 rounded-xl object-cover">
                            <span class="font-bold text-stone-800">{{ $product->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-stone-600">{{ $product->category->name }}</td>
                        <td class="px-6 py-4 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('products.update', $product->id) }}" class="flex items-center gap-2">
                                @csrf @method('PUT')
                                <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                                <input type="hidden" name="name" value="{{ $product->name }}">
                                <input type="hidden" name="price" value="{{ $product->price }}">
                                <input type="number" name="stock" value="{{ $product->stock }}" class="w-20 border-[#AEB7C7]/50 rounded-lg text-sm py-1">
                                <button type="submit" class="bg-stone-100 hover:bg-stone-200 px-2.5 py-1 rounded-lg text-xs font-semibold">Simpan</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('products.destroy', $product->id) }}" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>