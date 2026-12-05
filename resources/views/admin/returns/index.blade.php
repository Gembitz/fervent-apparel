@extends('admin.layouts.app')

@section('title', 'Kelola Retur & Pengembalian Dana — Admin FERVENT')

@section('breadcrumb')
    <span class="text-[#1B2A4A] font-semibold">Retur &amp; Pengembalian Dana</span>
@endsection

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-2xl font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-2xl font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-[#1B2A4A]">Retur Barang &amp; Pengembalian Dana</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Verifikasi pengajuan retur pelanggan dan cairkan refund melalui Transfer Bank, E-Wallet, atau Poin Belanja (1 Poin = Rp1).
            </p>
        </div>
    </div>

    {{-- Statistik Retur --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.returns.index', ['status' => 'menunggu_konfirmasi']) }}" class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-amber-400 transition">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Menunggu Konfirmasi</span>
            <p class="text-2xl font-black text-amber-600 mt-2">{{ $stats['menunggu'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Perlu ditinjau admin</p>
        </a>
        <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Proses Kirim Balik</span>
            <p class="text-2xl font-black text-blue-600 mt-2">{{ $stats['diproses'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Disetujui / dalam pengiriman</p>
        </div>
        <a href="{{ route('admin.returns.index', ['status' => 'refund_selesai']) }}" class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-400 transition">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Refund Selesai</span>
            <p class="text-2xl font-black text-emerald-600 mt-2">{{ $stats['selesai'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Dana / poin sudah cair</p>
        </a>
        <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Dana Dikembalikan</span>
            <p class="text-xl font-black text-[#1B2A4A] mt-2">Rp{{ number_format($stats['total_nominal_refund'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi refund selesai</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('admin.returns.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-col md:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode retur, kode pesanan, nama pelanggan, rekening..."
               class="flex-1 text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">

        <select name="status" class="text-xs px-3 py-2.5 bg-white border border-slate-200 rounded-xl">
            <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="menunggu_konfirmasi" {{ request('status') === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
            <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui (Kirim Barang)</option>
            <option value="barang_dikirim" {{ request('status') === 'barang_dikirim' ? 'selected' : '' }}>Barang Dikirim Pembeli</option>
            <option value="refund_selesai" {{ request('status') === 'refund_selesai' ? 'selected' : '' }}>Refund Selesai</option>
            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>

        <select name="metode" class="text-xs px-3 py-2.5 bg-white border border-slate-200 rounded-xl">
            <option value="">Semua Metode Refund</option>
            <option value="bank" {{ request('metode') === 'bank' ? 'selected' : '' }}>Transfer Bank</option>
            <option value="ewallet" {{ request('metode') === 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
            <option value="poin" {{ request('metode') === 'poin' ? 'selected' : '' }}>Poin Belanja</option>
        </select>

        <button type="submit" class="px-5 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold rounded-xl transition cursor-pointer">
            Filter
        </button>
    </form>

    {{-- Tabel Daftar Retur --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="py-3.5 px-4">Kode Retur &amp; Pesanan</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Alasan</th>
                        <th class="py-3.5 px-4">Metode &amp; Tujuan Refund</th>
                        <th class="py-3.5 px-4 text-right">Nominal Refund</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($returs as $r)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-[#1B2A4A] block">{{ $r->kode_retur }}</span>
                                <span class="text-[11px] text-slate-400 font-mono">Order: {{ $r->pesanan?->kode_pesanan }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $r->user?->name ?? '-' }}</span>
                                <span class="text-[11px] text-slate-400">{{ $r->user?->email ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-700">{{ $r->alasan }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block px-2 py-0.5 rounded font-bold text-[10px] uppercase mb-1
                                    {{ $r->metode_refund === 'poin' ? 'bg-amber-100 text-amber-800' : ($r->metode_refund === 'ewallet' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $r->metode_refund_label }}
                                </span>
                                @if($r->metode_refund !== 'poin')
                                    <p class="text-[11px] text-slate-600 font-mono">{{ $r->tujuan_penyedia }} • {{ $r->tujuan_nomor }}</p>
                                    <p class="text-[10px] text-slate-400">a.n. {{ $r->tujuan_nama }}</p>
                                @else
                                    <p class="text-[11px] text-amber-700 font-semibold">{{ number_format($r->poin_refund ?: $r->nominal_refund, 0, ',', '.') }} Poin</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-[#1B2A4A]">
                                Rp{{ number_format($r->nominal_refund, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold
                                    @if($r->status_retur === 'refund_selesai') bg-emerald-100 text-emerald-800
                                    @elseif($r->status_retur === 'ditolak') bg-rose-100 text-rose-800
                                    @elseif($r->status_retur === 'menunggu_konfirmasi') bg-amber-100 text-amber-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ $r->status_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.returns.show', $r->id_retur) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#1B2A4A] hover:bg-[#2563EB] text-white font-bold text-[11px] transition">
                                    Tinjau &amp; Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Belum ada pengajuan retur barang dari pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $returs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
