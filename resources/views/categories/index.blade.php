<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl font-medium">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#AEB7C7]/50">
            <h2 class="font-bold text-lg text-stone-900 mb-4">Tambah Kategori Baru</h2>
            <form method="POST" action="{{ route('categories.store') }}" class="flex gap-3">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori (misal: Manual Brew)" class="flex-1 border-[#AEB7C7]/50 rounded-xl text-sm">
                <button type="submit" class="bg-[#3C5AED] hover:bg-[#2F4AD4] text-white font-semibold px-5 py-2.5 rounded-xl text-sm">Simpan</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#AEB7C7]/50 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3.5">Nama Kategori</th>
                        <th class="px-6 py-3.5">Jumlah Menu</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($categories as $category)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-stone-800">{{ $category->name }}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 bg-[#3C5AED]/10 text-[#3C5AED] rounded-lg text-xs font-bold">{{ $category->products_count }} Menu</span></td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('categories.destroy', $category->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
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