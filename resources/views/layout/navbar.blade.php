<!-- Top Announcement Bar -->
<div class="bg-[#1B2A4A] text-white text-[11px] md:text-xs font-medium tracking-widest uppercase py-2 px-4 text-center border-b border-slate-700/40 relative z-30">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <span class="hidden sm:inline-block text-slate-300">CURATED EDITORIAL 2025</span>
        <div class="mx-auto text-center">
            <span>GRATIS ONGKIR SELURUH INDONESIA DENGAN BELANJA MIN. Rp500.000</span>
            <span class="mx-2 text-slate-400">|</span>
            <span class="text-amber-300 font-semibold">KODE: FERVENTVIP</span>
        </div>
        <div class="hidden sm:flex items-center space-x-4 text-slate-300">
            <a href="#" class="hover:text-white transition">Bantuan</a>
            <span>•</span>
            <a href="#" class="hover:text-white transition">Lacak Pesanan</a>
        </div>
    </div>
</div>

<!-- Main Navigation Bar -->
<header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200/80 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18">
            
            <!-- Left: Mobile Menu Toggle & Desktop Brand Navigation -->
            <div class="flex items-center space-x-6">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 -ml-2 text-slate-700 hover:text-[#1B2A4A] focus:outline-hidden" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Desktop Nav Links -->
                <nav class="hidden lg:flex items-center space-x-8 text-[13px] font-semibold tracking-wider uppercase">
                    @php
                        $category = request('category') ?? request()->segment(2);
                        $isMenActive = request()->is('men*') || request()->is('collections/men*') || $category === 'men';
                        $isNewReleaseActive = ($category === 'new-release');
                        $isWomenActive = ($category === 'women' || (request()->is('collections') && empty($category)));
                        $isCollectionsActive = request()->is('collections-page*');
                        $isSaleActive = ($category === 'sale');
                    @endphp
                    <a href="{{ route('products.index', ['category' => 'women']) }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isWomenActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        Women
                    </a>
                    <a href="{{ route('men.index') }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isMenActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        Men
                    </a>
                    <a href="{{ route('products.index', ['category' => 'new-release']) }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isNewReleaseActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        New Release
                    </a>
                    <a href="{{ route('collections.index') }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isCollectionsActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        Collections
                    </a>
                    <a href="{{ route('products.index', ['category' => 'sale']) }}" class="text-[#DC2626] hover:text-red-700 font-bold transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#DC2626] {{ $isSaleActive ? 'after:block' : 'after:hidden' }}">
                        Sale
                    </a>
                </nav>
            </div>

            <!-- Center: Brand Logo -->
            <div class="flex-1 text-center lg:flex-none">
                <a href="{{ url('/') }}" class="inline-block group text-center">
                    <span class="block text-xl md:text-2xl font-extrabold tracking-[0.25em] text-[#1B2A4A] uppercase transition-colors group-hover:text-[#2563EB]">
                        FERVENT
                    </span>
                    <span class="block text-[9px] tracking-[0.45em] text-slate-500 uppercase -mt-1 font-semibold group-hover:text-slate-700">
                        APPAREL
                    </span>
                </a>
            </div>

            <!-- Right: Utility Icons (Search, Account, Wishlist, Cart) -->
            <div class="flex items-center space-x-3 sm:space-x-5">
                <!-- Search Button -->
                <button type="button" @click="searchOpen = !searchOpen" class="p-2 text-slate-700 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100" title="Cari Produk">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                <!-- Account -->
                @auth
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button 
                            type="button" 
                            @click="userMenuOpen = !userMenuOpen" 
                            class="hidden sm:flex items-center gap-2 p-1.5 text-slate-700 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100" 
                            title="Akun Saya"
                        >
                            <div class="w-7 h-7 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center text-xs font-bold uppercase">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-xs font-semibold max-w-[100px] truncate text-slate-700">{{ Auth::user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div 
                            x-show="userMenuOpen" 
                            x-cloak 
                            @click.away="userMenuOpen = false" 
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1.5 z-50 text-xs"
                        >
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 bg-blue-50 text-[#2563EB] text-[10px] rounded-md font-medium uppercase">
                                    {{ Auth::user()->role ?? 'Member' }}
                                </span>
                            </div>

                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.products.index') }}" class="w-full text-left px-4 py-2 text-slate-700 hover:text-[#2563EB] hover:bg-slate-50 flex items-center gap-2 font-medium transition border-b border-slate-100">
                                    <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                    </svg>
                                    Dashboard Admin
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" class="mt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 flex items-center gap-2 font-medium transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:flex p-2 text-slate-700 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100" title="Masuk ke Akun">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @endauth

                <!-- Wishlist -->
                <a href="#" class="hidden sm:flex p-2 text-slate-700 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100 relative" title="Favorit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-[#DC2626] rounded-full"></span>
                </a>

                <!-- Cart Bag -->
                <a href="{{ route('cart.index') }}" class="p-2 text-slate-800 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100 relative flex items-center" title="Keranjang Belanja">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-[#1B2A4A] text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                        2
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- Search Popdown Bar -->
    <div x-show="searchOpen" x-cloak @click.away="searchOpen = false" x-transition class="bg-white border-t border-slate-200 px-4 py-3 shadow-inner">
        <div class="max-w-3xl mx-auto flex items-center">
            <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" placeholder="Cari koleksi blazer, dress poplin, celana palazzo..." class="w-full text-sm outline-hidden border-none focus:ring-0 text-slate-800 placeholder-slate-400 py-1 bg-transparent">
            <button type="button" @click="searchOpen = false" class="text-xs text-slate-500 hover:text-slate-800 uppercase font-semibold ml-2">Tutup</button>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileMenuOpen" x-cloak class="lg:hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs" @click="mobileMenuOpen = false"></div>
    <div x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="lg:hidden fixed inset-y-0 left-0 max-w-xs w-full bg-white shadow-xl z-50 p-6 flex flex-col justify-between overflow-y-auto">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div>
                    <span class="text-lg font-black tracking-widest text-[#1B2A4A] uppercase">FERVENT</span>
                    <span class="text-[9px] block tracking-widest text-slate-500 uppercase -mt-1">APPAREL</span>
                </div>
                <button type="button" @click="mobileMenuOpen = false" class="p-2 text-slate-500 hover:text-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="mt-6 flex flex-col space-y-4 text-sm font-semibold tracking-wide uppercase">
                <a href="{{ route('products.index', ['category' => 'women']) }}" class="py-2 border-b border-slate-100 flex items-center justify-between {{ $isWomenActive ? 'text-[#2563EB] font-bold' : 'text-slate-700 hover:text-[#1B2A4A]' }}">
                    <span>Women's Collection</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('men.index') }}" class="py-2 border-b border-slate-100 flex items-center justify-between {{ $isMenActive ? 'text-[#2563EB] font-bold' : 'text-slate-700 hover:text-[#1B2A4A]' }}">
                    <span>Men's Collection</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('products.index', ['category' => 'new-release']) }}" class="py-2 border-b border-slate-100 flex items-center justify-between {{ $isNewReleaseActive ? 'text-[#2563EB] font-bold' : 'text-slate-700 hover:text-[#1B2A4A]' }}">
                    <span>New Release</span>
                    <span class="text-[10px] bg-blue-100 text-[#2563EB] px-2 py-0.5 rounded-full font-bold">NEW</span>
                </a>
                <a href="{{ route('collections.index') }}" class="py-2 border-b border-slate-100 flex items-center justify-between {{ $isCollectionsActive ? 'text-[#2563EB] font-bold' : 'text-slate-700 hover:text-[#1B2A4A]' }}">
                    <span>Collections</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('products.index') }}" class="text-[#DC2626] hover:text-red-700 py-2 border-b border-slate-100 flex items-center justify-between">
                    <span>Sale / Clearance</span>
                    <span class="text-[10px] bg-red-100 text-[#DC2626] px-2 py-0.5 rounded-full font-bold">UP TO 50%</span>
                </a>
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.products.index') }}" class="text-[#2563EB] hover:text-[#1D4ED8] py-2 border-b border-slate-100 flex items-center justify-between font-bold">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                Dashboard Admin
                            </span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="py-2 border-b border-slate-100">
                        @csrf
                        <button type="submit" class="w-full text-left text-rose-600 hover:text-rose-700 flex items-center justify-between font-semibold uppercase tracking-wide">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Keluar (Logout)
                            </span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Akun Saya / Masuk
                        </span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endauth
            </div>
        </div>

            <div class="pt-6 border-t border-slate-200 text-xs text-slate-500 space-y-3">
                <p class="font-medium text-slate-700">Layanan Pelanggan</p>
                <p>WhatsApp: +62 811-2345-6789</p>
                <p>Senin - Minggu (09:00 - 21:00 WIB)</p>
            </div>
    </div>
</header>
