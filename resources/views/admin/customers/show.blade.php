@extends('admin.layouts.app')

@section('title', 'Detail Pelanggan — ' . $pelanggan->name)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">&larr; Kembali ke Daftar Pelanggan</a>
            <h1 class="text-2xl font-bold text-[#1B2A4A] mt-1">{{ $pelanggan->name }}</h1>
            <p class="text-sm text-slate-500">{{ $pelanggan->email }} • Bergabung {{ $pelanggan->created_at?->format('d M Y') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if(! $pelanggan->email_verified_at)
                <form method="POST" action="{{ route('admin.customers.verify-email', $pelanggan->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold">
                        Verifikasi Email Manual
                    </button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.customers.toggle-status', $pelanggan->id) }}">
                @csrf @method('PATCH')
                <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ ($pelanggan->is_active ?? true) ? 'bg-amber-50 hover:bg-amber-100 text-amber-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                    {{ ($pelanggan->is_active ?? true) ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.customers.destroy', $pelanggan->id) }}" onsubmit="return confirm('Yakin ingin menghapus permanen pelanggan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                    Hapus Permanen
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">{{ session('error') }}</div>
    @endif

    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
            <p class="text-xs text-slate-400 font-semibold uppercase">Total Pesanan</p>
            <p class="text-2xl font-extrabold text-[#1B2A4A] mt-1">{{ $ringkasan['total_pesanan'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
            <p class="text-xs text-slate-400 font-semibold uppercase">Total Belanja</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp{{ number_format($ringkasan['total_belanja'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
            <p class="text-xs text-slate-400 font-semibold uppercase">Poin Reward</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($pelanggan->poin_reward ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80">
            <p class="text-xs text-slate-400 font-semibold uppercase">Item di Keranjang</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $ringkasan['item_keranjang'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Edit Data Pelanggan --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 space-y-4">
            <h2 class="text-base font-bold text-[#1B2A4A]">Edit Profil Pelanggan</h2>
            <form method="POST" action="{{ route('admin.customers.update', $pelanggan->id) }}" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $pelanggan->name) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $pelanggan->email) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Poin Reward</label>
                    <input type="number" name="poin_reward" value="{{ old('poin_reward', $pelanggan->poin_reward) }}" min="0" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- Riwayat Pesanan & Alamat --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80">
                <h2 class="text-base font-bold text-[#1B2A4A] mb-3">Riwayat Pesanan Terbaru</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-xs text-slate-400 uppercase">
                                <th class="py-2">Kode</th>
                                <th class="py-2">Status</th>
                                <th class="py-2 text-right">Total</th>
                                <th class="py-2 text-right">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($pelanggan->pesanan as $order)
                                <tr>
                                    <td class="py-2.5 font-semibold text-blue-600">
                                        <a href="{{ route('admin.orders.show', $order->id_pesanan) }}">{{ $order->kode_pesanan }}</a>
                                    </td>
                                    <td class="py-2.5 capitalize">{{ $order->status_pesanan }}</td>
                                    <td class="py-2.5 text-right font-semibold">Rp{{ number_format($order->total_tagihan, 0, ',', '.') }}</td>
                                    <td class="py-2.5 text-right text-xs text-slate-500">{{ $order->created_at?->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/80">
                <h2 class="text-base font-bold text-[#1B2A4A] mb-3">Buku Alamat Pengiriman</h2>
                <div class="space-y-3">
                    @forelse($pelanggan->alamatPengiriman as $alamat)
                        <div class="p-3.5 rounded-xl border border-slate-200 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-[#1B2A4A]">{{ $alamat->label }} — {{ $alamat->nama_penerima }}</span>
                                @if($alamat->is_utama)
                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-blue-100 text-blue-700">Utama</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-1">{{ $alamat->nomor_telepon }}</p>
                            <p class="text-xs text-slate-600 mt-1">{{ $alamat->alamat_lengkap }}, {{ $alamat->kecamatan }}, {{ $alamat->kota }}, {{ $alamat->provinsi }} {{ $alamat->kode_pos }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada alamat tersimpan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

