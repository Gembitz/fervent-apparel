<!-- Top Announcement Bar -->
<div class="bg-[#1B2A4A] text-white text-[11px] md:text-xs font-medium tracking-widest uppercase py-2 px-4 text-center border-b border-slate-700/40 relative z-30">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <span class="hidden sm:inline-block text-slate-300">CURATED EDITORIAL 2025</span>
        <div class="mx-auto text-center">
            @php
                $announcementText = \App\Models\Pengaturan::getValue(
                    'announcement_bar_text',
                    'GRATIS ONGKIR SELURUH INDONESIA DENGAN BELANJA MIN. RP500.000 | KODE: FERVENTVIP'
                );
            @endphp
            <span>{{ $announcementText }}</span>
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
                        $isHomeActive = request()->is('/');
                        $isMenActive = request()->is('men*') || request()->is('collections/men*') || strtolower((string) request('category')) === 'men';
                        $isNewReleaseActive = request()->is('new-release*') || request()->is('collections/new-release*') || strtolower((string) request('category')) === 'new-release';
                        $isCollectionsActive = request()->routeIs('collections.index') || request()->is('collections-page*');
                        $isSaleActive = request()->routeIs('sale.*') || request()->is('sale*');
                        $isWomenActive = !$isHomeActive && !$isMenActive && !$isNewReleaseActive && !$isCollectionsActive && !$isSaleActive && (
                            request()->is('collections/women*') ||
                            request()->is('collections/dresses*') ||
                            request()->is('collections/skirts*') ||
                            request()->is('collections/tops*') ||
                            request()->is('collections/outerwear*') ||
                            request()->is('collections/pants*') ||
                            strtolower((string) request('category')) === 'women'
                        );
                    @endphp
                    <a href="{{ route('products.index', ['category' => 'women']) }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isWomenActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        Women
                    </a>
                    <a href="{{ route('men.index') }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isMenActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        Men
                    </a>
                    <a href="{{ route('new-release.index') }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isNewReleaseActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        New Release
                    </a>
                    <a href="{{ route('collections.index') }}" class="transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#1B2A4A] {{ $isCollectionsActive ? 'after:block text-[#2563EB] font-bold' : 'after:hidden text-slate-600 hover:text-[#1B2A4A]' }}">
                        Collections
                    </a>
                    <a href="{{ route('sale.index') }}" class="text-[#DC2626] hover:text-red-700 font-bold transition py-1 relative after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#DC2626] {{ $isSaleActive ? 'after:block' : 'after:hidden' }}">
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

                <!-- Account Dropdown & Profile Link -->
                <div class="relative hidden sm:block" x-data="{ accountMenu: false }" @click.outside="accountMenu = false">

                    <!-- Kondisi 1: Pengguna Sudah Masuk (Logged In) -->
                    <template x-if="isLoggedIn">
                        <div class="flex items-center gap-1.5">
                            <a
                                href="{{ route('profile') }}"
                                class="inline-flex items-center gap-2 py-1.5 pl-1.5 pr-3 rounded-full bg-slate-100 hover:bg-slate-200/80 text-[#1B2A4A] transition text-xs font-semibold group shadow-2xs"
                                title="Buka Halaman Profil & Pesanan"
                            >
                                <span class="w-6 h-6 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center text-[10px] font-bold uppercase shadow-xs shrink-0"
                                      x-text="currentUser?.fullName ? currentUser.fullName.charAt(0) : 'U'">
                                </span>
                                <span class="max-w-[110px] truncate" x-text="currentUser?.fullName ? currentUser.fullName.split(' ')[0] : 'Profil'"></span>
                            </a>
                            <button
                                type="button"
                                @click="accountMenu = !accountMenu"
                                class="p-1.5 text-slate-500 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100"
                                title="Opsi Akun"
                            >
                                <svg class="w-3.5 h-3.5 transition duration-200" :class="accountMenu ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                    </template>

                    <!-- Kondisi 2: Pengguna Belum Masuk -->
                    <template x-if="!isLoggedIn">
                        <button
                            type="button"
                            @click="accountMenu = !accountMenu"
                            class="p-2 text-slate-700 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100 flex items-center"
                            title="Masuk / Daftar Akun"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>
                    </template>

                    <!-- Dropdown Menu -->
                    <div
                        x-show="accountMenu"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-xs"
                    >
                        <!-- Menu Saat Sudah Login -->
                        <div x-show="isLoggedIn">
                            <div class="px-3.5 py-2.5 border-b border-slate-100 bg-slate-50/60 rounded-t-xl mb-1">
                                <p class="font-bold text-[#1B2A4A] text-xs truncate" x-text="currentUser?.fullName || 'Member FERVENT'"></p>
                                <p class="text-[10px] text-slate-500 truncate mt-0.5" x-text="currentUser?.email || ''"></p>
                                <div class="mt-1.5 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span class="text-[9px] uppercase tracking-wider font-semibold"
                                          :class="currentUser?.isAdmin || currentUser?.role === 'admin' ? 'text-indigo-700' : 'text-emerald-700'"
                                          x-text="(currentUser?.isAdmin || currentUser?.role === 'admin') ? 'Administrator' : 'Akun Terverifikasi'"></span>
                                </div>
                            </div>
                            <template x-if="currentUser?.role === 'admin'">
                                <a href="{{ route('admin.variants.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-blue-700 bg-blue-50 hover:bg-blue-100/80 transition font-bold text-xs rounded-xl mx-1 mb-1">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    <span>Dashboard Stok & Admin</span>
                                </a>
                            </template>
                            <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 hover:bg-slate-50 hover:text-[#1B2A4A] transition font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>Profil Pengguna</span>
                            </a>
                            <a href="{{ route('profile') }}?tab=orders" class="flex items-center justify-between px-3.5 py-2 text-slate-700 hover:bg-slate-50 hover:text-[#1B2A4A] transition font-medium">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    <span>Pesanan Saya</span>
                                </span>
                            </a>
                            <a href="{{ route('profile') }}?tab=address" class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 hover:bg-slate-50 hover:text-[#1B2A4A] transition font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Edit Lokasi & Alamat</span>
                            </a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <button type="button" @click="logoutUser()" class="w-full text-left flex items-center gap-2.5 px-3.5 py-2 text-red-600 hover:bg-red-50/70 transition font-medium text-xs">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar (Logout)</span>
                            </button>
                        </div>

                        <!-- Menu Saat Belum Login -->
                        <div x-show="!isLoggedIn">
                            <div class="px-3 py-2 border-b border-slate-100">
                                <p class="font-bold text-[#1B2A4A]">Akun FERVENT</p>
                                <p class="text-[10px] text-slate-400">Akses koleksi & pesanan</p>
                            </div>
                            <a href="{{ route('login') }}" class="flex items-center gap-2.5 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-[#1B2A4A] transition font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                Masuk Akun
                            </a>
                            <a href="{{ route('register') }}" class="flex items-center gap-2.5 px-3 py-2 text-[#2563EB] hover:bg-blue-50/50 transition font-semibold">
                                <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                Daftar Akun Baru
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Wishlist -->
                <a href="{{ route('favorites.index') }}" class="flex p-2 text-slate-700 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100 relative items-center" title="Favorit Saya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span x-show="favoriteCount > 0" x-text="favoriteCount" x-cloak class="absolute -top-1 -right-1 bg-[#DC2626] text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center"></span>
                </a>

                <!-- Cart Bag -->
                <a href="{{ route('cart.index') }}" class="p-2 text-slate-800 hover:text-[#1B2A4A] transition rounded-full hover:bg-slate-100 relative flex items-center" title="Keranjang Belanja">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-1 -right-1 bg-[#DC2626] text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center animate-pulse">
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- Search Popdown Bar -->
    <div x-show="searchOpen" x-cloak @click.away="searchOpen = false" x-transition class="bg-white border-t border-slate-200 px-4 py-3 shadow-inner">
        <form action="{{ route('products.index') }}" method="GET" class="max-w-3xl mx-auto flex items-center">
            <svg class="w-5 h-5 text-slate-400 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari koleksi blazer, dress poplin, celana palazzo..."
                class="w-full text-sm outline-hidden border-none focus:ring-0 text-slate-800 placeholder-slate-400 py-1 bg-transparent"
            >
            <button type="submit" class="text-xs bg-[#1B2A4A] text-white px-3 py-1.5 rounded-lg hover:bg-[#243B66] uppercase font-semibold ml-2 shrink-0">Cari</button>
            <button type="button" @click="searchOpen = false" class="text-xs text-slate-500 hover:text-slate-800 uppercase font-semibold ml-2 shrink-0">Tutup</button>
        </form>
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
                <a href="{{ route('products.index', ['category' => 'dresses']) }}" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                    <span>Dresses & Gowns</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('collections.index') }}" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                    <span>Curated Lookbook</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('sale.index') }}" class="text-[#DC2626] hover:text-red-700 py-2 border-b border-slate-100 flex items-center justify-between font-bold">
                    <span>Flash Sale Spesial</span>
                    <span class="text-[10px] bg-red-100 text-[#DC2626] px-2 py-0.5 rounded-full font-bold">UP TO 60%</span>
                </a>
                {{-- Section Akun Mobile: Berubah sesuai status login --}}
                <div x-show="isLoggedIn" class="pt-2 border-t border-slate-100 space-y-2">
                    <div class="p-3 bg-slate-50 rounded-2xl flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center font-bold text-sm shrink-0 uppercase"
                             x-text="currentUser?.fullName ? currentUser.fullName.charAt(0) : 'U'">
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-[#1B2A4A] truncate" x-text="currentUser?.fullName || 'Member FERVENT'"></p>
                            <p class="text-[10px] text-slate-500 truncate" x-text="currentUser?.email || ''"></p>
                        </div>
                    </div>
                    <template x-if="currentUser?.role === 'admin'">
                        <a href="{{ route('admin.variants.index') }}" class="text-blue-700 bg-blue-50 hover:bg-blue-100/80 px-2.5 py-2 rounded-lg font-bold border border-blue-200 flex items-center justify-between mb-1.5">
                            <span class="flex items-center gap-2.5 text-xs">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Dashboard Stok & Admin
                            </span>
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </template>
                    <a href="{{ route('profile') }}" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                        <span class="flex items-center gap-2.5 text-xs font-medium">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil Pengguna
                        </span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('profile') }}?tab=orders" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                        <span class="flex items-center gap-2.5 text-xs font-medium">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            Pesanan Saya
                        </span>
                        <span class="px-2 py-0.5 text-[9px] bg-blue-100 text-blue-700 font-bold rounded-full">Dalam Pengiriman</span>
                    </a>
                    <a href="{{ route('profile') }}?tab=address" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                        <span class="flex items-center gap-2.5 text-xs font-medium">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Edit Lokasi & Alamat
                        </span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <button type="button" @click="logoutUser()" class="w-full text-left py-2 text-xs text-red-600 hover:text-red-700 font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar (Logout)
                    </button>
                </div>

                <div x-show="!isLoggedIn">
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-[#1B2A4A] py-2 border-b border-slate-100 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Masuk Akun
                        </span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('register') }}" class="text-[#2563EB] hover:text-[#1D4ED8] py-2 border-b border-slate-100 flex items-center justify-between font-semibold">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            Daftar Akun Baru
                        </span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>

            <div class="pt-6 border-t border-slate-200 text-xs text-slate-500 space-y-3">
                <p class="font-medium text-slate-700">Layanan Pelanggan</p>
                <p>WhatsApp: +62 811-2345-6789</p>
                <p>Senin - Minggu (09:00 - 21:00 WIB)</p>
            </div>
    </div>
</header>
