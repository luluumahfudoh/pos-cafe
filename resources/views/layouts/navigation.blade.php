<nav x-data="{ open: false }" class="bg-white border-b border-[#AEB7C7]/40 text-slate-800 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo Alonica Café -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-wide text-[#3C5AED]">
                    <img src="{{ asset('images/logo2-2.png') }}" alt="Logo Alonica Café" class="w-8 h-8 rounded-lg object-cover">
                    <span>Alonica Café</span>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#3C5AED] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-[#AEB7C7]/20 hover:text-slate-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('pos.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('pos.*') ? 'bg-[#3C5AED] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-[#AEB7C7]/20 hover:text-slate-900' }}">
                        Kasir (POS)
                    </a>
                    <a href="{{ route('products.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-[#3C5AED] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-[#AEB7C7]/20 hover:text-slate-900' }}">
                        Kelola Menu
                    </a>
                    <a href="{{ route('categories.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('categories.*') ? 'bg-[#3C5AED] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-[#AEB7C7]/20 hover:text-slate-900' }}">
                        Kategori
                    </a>
                    <a href="{{ route('orders.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-[#3C5AED] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-[#AEB7C7]/20 hover:text-slate-900' }}">
                        Riwayat Transaksi
                    </a>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3.5 py-2 border border-[#AEB7C7]/60 text-sm leading-4 font-medium rounded-xl text-slate-700 bg-[#F7F7F8] hover:bg-[#AEB7C7]/20 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ms-2 -me-0.5 h-4 w-4 text-[#AEB7C7]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('api.products')" target="_blank">
                            Cek JSON REST API
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>