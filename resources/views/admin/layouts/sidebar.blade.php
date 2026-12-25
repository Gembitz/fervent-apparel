{{-- Mobile Sidebar Overlay --}}
<div
    x-show="mobileSidebarOpen"
    x-cloak
    @click="mobileSidebarOpen = false"
    class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
></div>

{{-- Sidebar --}}
<aside
    class="fixed inset-y-0 left-0 z-50 flex flex-col bg-gradient-to-b from-[#1B2A4A] via-[#1B2A4A] to-[#101B30] shadow-2xl transition-all duration-300 sidebar-scroll"
    :class="[
        sidebarOpen ? 'w-64' : 'w-20',
        mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
    ]"
>
    {{-- Brand Header --}}
    <div class="flex items-center justify-between h-16 px-4 border-b border-white/10 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
            <div class="w-9 h-9 bg-[#2563EB] rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-blue-500/20">
                <span class="text-white font-extrabold text-sm">F</span>
            </div>
            <div x-show="sidebarOpen" x-cloak x-transition class="whitespace-nowrap">
                <span class="block text-sm font-extrabold tracking-[0.15em] text-white uppercase leading-tight">FERVENT</span>
                <span class="block text-[8px] tracking-[0.3em] text-slate-400 uppercase -mt-0.5">ADMIN PANEL</span>
            </div>
        </a>
        {{-- Close button (mobile only) --}}
        <button @click="mobileSidebarOpen = false" class="lg:hidden p-1.5 text-slate-400 hover:text-white transition rounded-lg hover:bg-white/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 sidebar-scroll">
        {{-- Section Label --}}
        <p class="text-[10px] font-bold tracking-widest uppercase text-slate-500 px-3 mb-2" x-show="sidebarOpen" x-cloak>Menu Utama</p>

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  {{ (request()->is('admin') || request()->is('admin/dashboard')) ? 'bg-[#2563EB] text-white shadow-md shadow-blue-500/25' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Dashboard</span>
        </a>

        {{-- Produk --}}
        <a href="{{ url('/admin/products') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  {{ request()->is('admin/products*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-500/25' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Data Produk</span>
        </a>

        {{-- Stok & Varian --}}
        <a href="{{ url('/admin/variants') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  {{ request()->is('admin/variants*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-500/25' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Stok & Varian</span>
        </a>

        {{-- Kategori --}}
        @php
            $isCategoriesActive = request()->is('admin/categories*');
        @endphp
        <a href="{{ route('admin.categories.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ $isCategoriesActive ? 'bg-[#2563EB] text-white shadow-md shadow-blue-900/30 font-semibold' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Kategori</span>
        </a>

        {{-- Pesanan --}}
        @php
            $isOrdersActive = request()->is('admin/orders*');
            $isReturnsActive = request()->is('admin/returns*');
            $pendingReturnsCount = \App\Models\ReturPesanan::where('status_retur', 'menunggu_konfirmasi')->count();
        @endphp
        <a href="{{ route('admin.orders.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ $isOrdersActive ? 'bg-[#2563EB] text-white shadow-md shadow-blue-900/30 font-semibold' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Pesanan</span>
        </a>

        {{-- Retur & Pengembalian Dana --}}
        <a href="{{ route('admin.returns.index') }}"
           class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ $isReturnsActive ? 'bg-[#2563EB] text-white shadow-md shadow-blue-900/30 font-semibold' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <span class="flex items-center gap-3 min-w-0">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                </svg>
                <span x-show="sidebarOpen" x-cloak class="truncate">Retur &amp; Refund</span>
            </span>
            @if($pendingReturnsCount > 0)
                <span x-show="sidebarOpen" x-cloak class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-[#1B2A4A]">{{ $pendingReturnsCount }}</span>
            @endif
        </a>

        {{-- Pelanggan --}}
        @php
            $isCustomersActive = request()->is('admin/customers*');
        @endphp
        <a href="{{ route('admin.customers.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ $isCustomersActive ? 'bg-[#2563EB] text-white shadow-md shadow-blue-900/30 font-semibold' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Pelanggan</span>
        </a>

        {{-- Section Divider --}}
        <div class="pt-4 pb-2">
            <hr class="border-white/10">
        </div>
        <p class="text-[10px] font-bold tracking-widest uppercase text-slate-500 px-3 mb-2" x-show="sidebarOpen" x-cloak>Lainnya</p>

        {{-- Laporan --}}
        <a href="{{ url('/admin/reports') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  {{ request()->is('admin/reports*') || request()->is('owner/reports*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-500/25' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Laporan Keuangan</span>
        </a>

        {{-- Jadwal Flash Sale --}}
        <a href="{{ route('admin.flash-sale.edit') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  {{ request()->is('admin/flash-sale*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-500/25' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Jadwal Flash Sale</span>
        </a>

        {{-- Pengaturan --}}
        <a href="{{ route('admin.settings.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  {{ request()->is('admin/settings*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-500/25' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Pengaturan</span>
        </a>
    </nav>

    {{-- Sidebar Footer: Toggle & Back to Store --}}
    <div class="border-t border-white/10 p-3 flex-shrink-0 space-y-2">
        {{-- Back to Storefront --}}
        <a href="{{ url('/') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/8 hover:text-white transition-all duration-200"
           :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Kembali ke Toko</span>
        </a>

        {{-- Collapse Toggle (Desktop only) --}}
        <button
            @click="sidebarOpen = !sidebarOpen"
            class="hidden lg:flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/8 hover:text-white transition-all duration-200 w-full"
            :class="!sidebarOpen && 'justify-center'"
        >
            <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-300" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
            <span x-show="sidebarOpen" x-cloak>Tutup Sidebar</span>
        </button>
    </div>
</aside>

