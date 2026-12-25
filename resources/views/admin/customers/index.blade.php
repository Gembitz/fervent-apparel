@extends('admin.layouts.app')

@section('title', 'Kelola Pelanggan — Admin Fervent Apparel')

@section('content')
<div class="space-y-6" x-data="{ showAddModal: false }">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1B2A4A]">Kelola Pelanggan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pantau data pelanggan, status akun, poin reward, dan riwayat transaksi.</p>
        </div>
        <button type="button" @click="showAddModal = true"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Pelanggan
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pelanggan</p>
            <p class="text-2xl font-extrabold text-[#1B2A4A] mt-1">{{ number_format($stats['total_pelanggan']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-emerald-500 uppercase tracking-wider">Akun Aktif</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($stats['pelanggan_aktif']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-blue-500 uppercase tracking-wider">Terverifikasi</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ number_format($stats['pelanggan_terverifikasi']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold text-amber-500 uppercase tracking-wider">Baru Bulan Ini</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">+{{ number_format($stats['pelanggan_baru_bulan_ini']) }}</p>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <form method="GET" action="{{ route('admin.customers.index') }}" class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, telepon, atau kota..."
            class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

        <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
            <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
        </select>

        <select name="verified" class="rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
            <option value="all" {{ request('verified', 'all') === 'all' ? 'selected' : '' }}>Semua Verifikasi</option>
            <option value="verified" {{ request('verified') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
            <option value="unverified" {{ request('verified') === 'unverified' ? 'selected' : '' }}>Belum Verifikasi</option>
        </select>

        <select name="sort" class="rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
            <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
            <option value="belanja_terbanyak" {{ request('sort') === 'belanja_terbanyak' ? 'selected' : '' }}>Belanja Terbanyak</option>
            <option value="pesanan_terbanyak" {{ request('sort') === 'pesanan_terbanyak' ? 'selected' : '' }}>Pesanan Terbanyak</option>
            <option value="poin_tertinggi" {{ request('sort') === 'poin_tertinggi' ? 'selected' : '' }}>Poin Tertinggi</option>
            <option value="nama_asc" {{ request('sort') === 'nama_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
        </select>

        <button type="submit" class="px-5 py-2 bg-[#1B2A4A] hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition">
            Filter
        </button>
    </form>

    {{-- Customers Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-center">Pesanan</th>
                        <th class="px-5 py-3.5 text-right">Total Belanja</th>
                        <th class="px-5 py-3.5 text-right">Poin</th>
                        <th class="px-5 py-3.5">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pelanggans as $p)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-[#1B2A4A]">{{ $p->name }}</div>
                                <div class="text-xs text-slate-500">{{ $p->email }}</div>
                                @if($p->alamatUtama)
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $p->alamatUtama->kota }} • {{ $p->alamatUtama->nomor_telepon }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 space-y-1">
                                <div>
                                    @if($p->is_active ?? true)
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700">Nonaktif</span>
                                    @endif
                                </div>
                                <div>
                                    @if($p->email_verified_at)
                                        <span class="text-[11px] text-blue-600 font-medium">✓ Email Terverifikasi</span>
                                    @else
                                        <span class="text-[11px] text-amber-600 font-medium">Belum Verifikasi</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-center font-semibold text-slate-700">{{ $p->pesanan_count }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-[#1B2A4A]">
                                Rp{{ number_format($p->total_belanja ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-semibold text-amber-600">
                                {{ number_format($p->poin_reward ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">
                                {{ $p->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.customers.show', $p->id) }}"
                                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                        Detail
                                    </a>
                                    <form method="POST" action="{{ route('admin.customers.toggle-status', $p->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ ($p->is_active ?? true) ? 'bg-amber-50 hover:bg-amber-100 text-amber-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                            {{ ($p->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data pelanggan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pelanggans->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $pelanggans->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Pelanggan --}}
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="showAddModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#1B2A4A]">Tambah Pelanggan Baru</h2>
                <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.customers.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi (Min. 8 karakter)</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Poin Reward Awal</label>
                    <input type="number" name="poin_reward" value="0" min="0" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="verified" value="1" id="verifiedCheck" checked class="rounded">
                    <label for="verifiedCheck" class="text-xs text-slate-600">Tandai email langsung terverifikasi</label>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-sm font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

