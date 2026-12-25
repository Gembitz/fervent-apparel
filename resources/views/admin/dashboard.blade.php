@extends('admin.layouts.app')

@section('title', 'Dashboard — Admin FERVENT APPAREL')

@section('breadcrumb')
    <span class="text-[#1B2A4A] font-semibold">Dashboard</span>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Dashboard Operasional</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan kinerja toko, pesanan, retur, stok, dan ulasan pelanggan Fervent Apparel.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl transition shadow-xs">
                + Tambah Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-[#1B2A4A] text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                Kelola Pesanan
            </a>
            <a href="{{ route('admin.flash-sale.edit') }}" class="inline-flex items-center gap-2 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                Atur Flash Sale
            </a>
            <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl transition">
                Pengaturan Toko
            </a>
        </div>
    </div>

    {{-- Top KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Omzet Pesanan Selesai</span>
            <p class="text-2xl font-extrabold text-[#1B2A4A] mt-2">
                Rp{{ number_format($metrics['total_revenue'], 0, ',', '.') }}
            </p>
            <p class="text-xs text-emerald-600 font-medium mt-1">
                Hari ini: Rp{{ number_format($metrics['today_revenue'], 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total Pesanan</span>
            <p class="text-2xl font-extrabold text-[#1B2A4A] mt-2">{{ $metrics['total_orders'] }}</p>
            <p class="text-xs text-slate-500 mt-1">
                <strong class="text-amber-600">{{ $metrics['orders_to_process'] }}</strong> perlu diproses &bull;
                <strong class="text-emerald-600">{{ $metrics['completed_orders'] }}</strong> selesai
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Katalog &amp; Stok Varian</span>
            <p class="text-2xl font-extrabold text-[#1B2A4A] mt-2">
                {{ $metrics['active_products'] }} <span class="text-sm font-medium text-slate-400">/ {{ $metrics['total_products'] }} produk</span>
            </p>
            <p class="text-xs mt-1 {{ $metrics['low_stock_count'] > 0 ? 'text-rose-600 font-semibold' : 'text-slate-500' }}">
                {{ $metrics['low_stock_count'] }} varian stok menipis (&le; 5)
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Pelanggan &amp; Kepuasan</span>
            <p class="text-2xl font-extrabold text-[#1B2A4A] mt-2">{{ $metrics['total_customers'] }} <span class="text-sm font-medium text-slate-400">akun</span></p>
            <p class="text-xs text-slate-500 mt-1">
                Rating: <strong class="text-amber-600">{{ number_format($metrics['avg_rating'], 1) }}★</strong> ({{ $metrics['total_reviews'] }} ulasan) &bull; {{ $metrics['total_favorites'] }} favorit
            </p>
        </div>
    </div>

    {{-- Action Alerts Row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between p-4 rounded-2xl bg-blue-50/80 border border-blue-200 hover:bg-blue-50 transition">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700 block">Pesanan Perlu Diproses</span>
                <span class="text-xl font-black text-[#1B2A4A]">{{ $metrics['orders_to_process'] }} Pesanan</span>
            </div>
            <span class="text-xs font-bold text-blue-700">Lihat &rarr;</span>
        </a>

        <a href="{{ route('admin.returns.index') }}" class="flex items-center justify-between p-4 rounded-2xl bg-amber-50/80 border border-amber-200 hover:bg-amber-50 transition">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800 block">Retur Menunggu Konfirmasi</span>
                <span class="text-xl font-black text-[#1B2A4A]">{{ $metrics['pending_returns'] }} Pengajuan</span>
            </div>
            <span class="text-xs font-bold text-amber-800">Tinjau &rarr;</span>
        </a>

        <a href="{{ route('admin.variants.index') }}" class="flex items-center justify-between p-4 rounded-2xl bg-rose-50/80 border border-rose-200 hover:bg-rose-50 transition">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700 block">Varian Stok Habis</span>
                <span class="text-xl font-black text-[#1B2A4A]">{{ $metrics['out_of_stock_count'] }} SKU</span>
            </div>
            <span class="text-xs font-bold text-rose-700">Isi Stok &rarr;</span>
        </a>
    </div>

    {{-- Bottom Two Columns: Recent Orders & Low Stock Alert --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#1B2A4A]">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Semua Pesanan</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-mono font-bold text-[#1B2A4A]">{{ $order->kode_pesanan }}</td>
                                <td class="px-5 py-3 text-slate-700">{{ $order->user?->name ?? 'Pelanggan' }}</td>
                                <td class="px-5 py-3 font-semibold text-slate-800">Rp{{ number_format($order->total_tagihan, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ $order->status_pesanan }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id_pesanan) }}" class="text-[#2563EB] font-semibold hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#1B2A4A]">Peringatan Stok Menipis</h2>
                <a href="{{ route('admin.variants.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Kelola</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($lowStockVariants as $var)
                    <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 truncate">{{ $var->produk?->nama_produk ?? 'Produk' }}</p>
                            <p class="text-[11px] text-slate-400">Ukuran: {{ $var->ukuran }} &bull; Warna: {{ $var->warna }}</p>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-full font-bold text-[11px] {{ $var->stok_fisik <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                            Stok: {{ $var->stok_fisik }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-xs text-slate-400">Semua stok varian dalam kondisi aman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
