{{-- Top Header Bar --}}
<header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 border-b border-slate-200/80 shadow-xs">
    <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">

        {{-- Left: Mobile Menu Toggle & Breadcrumb --}}
        <div class="flex items-center gap-4">
            {{-- Mobile Menu Button --}}
            <button
                @click="mobileSidebarOpen = !mobileSidebarOpen"
                class="lg:hidden p-2 -ml-2 text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 rounded-xl transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Breadcrumb --}}
            <nav class="hidden sm:flex items-center text-xs text-slate-400 font-medium tracking-wide">
                <a href="{{ url('/admin/products') }}" class="hover:text-[#1B2A4A] transition">Admin</a>
                @hasSection('breadcrumb')
                    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    @yield('breadcrumb')
                @endif
            </nav>
        </div>

        {{-- Right: Search, Notifications & User --}}
        <div class="flex items-center gap-2 sm:gap-4">

            {{-- Search Box --}}
            <div class="hidden md:flex items-center bg-slate-100 rounded-xl px-3 py-2 w-64 focus-within:ring-2 focus-within:ring-[#2563EB]/30 focus-within:bg-white transition border border-transparent focus-within:border-[#2563EB]/30">
                <svg class="w-4 h-4 text-slate-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    placeholder="Cari produk, kategori..."
                    class="bg-transparent text-sm text-slate-700 placeholder-slate-400 outline-none w-full"
                >
            </div>

            {{-- Notifications --}}
            <button class="p-2 text-slate-500 hover:text-[#1B2A4A] hover:bg-slate-100 rounded-xl transition relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#DC2626] rounded-full ring-2 ring-white"></span>
            </button>

            {{-- User Avatar & Dropdown --}}
            <div class="relative" x-data="{ open: false }">
                <button
                    @click="open = !open"
                    class="flex items-center gap-2 p-1.5 hover:bg-slate-100 rounded-xl transition"
                >
                    <div class="w-8 h-8 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center text-xs font-bold uppercase shadow-sm">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-xs font-semibold text-slate-700 leading-tight">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-[10px] text-slate-400 leading-tight">Administrator</p>
                    </div>
                    <svg class="w-3.5 h-3.5 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Dropdown --}}
                <div
                    x-show="open"
                    x-cloak
                    @click.away="open = false"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95"
                    class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1.5 z-50 text-xs"
                >
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="font-semibold text-slate-800 truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email ?? 'admin@fervent.com' }}</p>
                    </div>
                    <a href="{{ url('/') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50 transition">
                        Kembali ke Toko
                    </a>
                    @auth
                    <form action="{{ route('logout') }}" method="POST" class="mt-0.5">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 font-medium transition">
                            Keluar (Logout)
                        </button>
                    </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

