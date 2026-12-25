@extends('admin.layouts.app')

@section('title', 'Pengaturan Toko — Admin FERVENT APPAREL')

@section('breadcrumb')
    <span class="text-[#1B2A4A] font-semibold">Pengaturan</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    {{-- Page Header --}}
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Pengaturan Toko</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kelola identitas toko, teks pengumuman navbar, tarif pengiriman, dan kebijakan retur/poin.</p>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. Identitas Toko --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
            <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider border-b border-slate-100 pb-3">
                1. Identitas &amp; Kontak Layanan Pelanggan
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="store_name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Toko</label>
                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $settings['store_name']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label for="store_tagline" class="block text-xs font-bold text-slate-700 mb-1.5">Tagline Toko</label>
                    <input type="text" id="store_tagline" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline']) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label for="support_email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Support</label>
                    <input type="email" id="support_email" name="support_email" value="{{ old('support_email', $settings['support_email']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label for="support_phone" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Telepon / WhatsApp CS</label>
                    <input type="text" id="support_phone" name="support_phone" value="{{ old('support_phone', $settings['support_phone']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
            </div>
            <div>
                <label for="store_address" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Gudang / Pengiriman Retur</label>
                <textarea id="store_address" name="store_address" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">{{ old('store_address', $settings['store_address']) }}</textarea>
            </div>
        </div>

        {{-- 2. Pengiriman, Poin, & Kebijakan Retur --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
            <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider border-b border-slate-100 pb-3">
                2. Operasional Pengiriman, Poin &amp; Retur
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="free_shipping_min" class="block text-xs font-bold text-slate-700 mb-1.5">Minimal Belanja Gratis Ongkir (Rp)</label>
                    <input type="number" id="free_shipping_min" name="free_shipping_min" min="0" value="{{ old('free_shipping_min', $settings['free_shipping_min']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label for="default_shipping_cost" class="block text-xs font-bold text-slate-700 mb-1.5">Ongkos Kirim Dasar (Rp)</label>
                    <input type="number" id="default_shipping_cost" name="default_shipping_cost" min="0" value="{{ old('default_shipping_cost', $settings['default_shipping_cost']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label for="points_per_10k_spend" class="block text-xs font-bold text-slate-700 mb-1.5">Poin Reward per Kelipatan Rp10.000</label>
                    <input type="number" id="points_per_10k_spend" name="points_per_10k_spend" min="0" value="{{ old('points_per_10k_spend', $settings['points_per_10k_spend']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label for="return_window_days" class="block text-xs font-bold text-slate-700 mb-1.5">Batas Waktu Pengajuan Retur (Hari)</label>
                    <input type="number" id="return_window_days" name="return_window_days" min="1" max="90" value="{{ old('return_window_days', $settings['return_window_days']) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                </div>
            </div>
        </div>

        {{-- 3. Pengaturan Jadwal Flash Sale --}}
        <div id="flash-sale-settings" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider">
                    3. Jadwal &amp; Waktu Berlangsung Flash Sale (WIB)
                </h2>
                <a href="{{ route('admin.flash-sale.edit') }}" class="text-[11px] font-semibold text-[#2563EB] hover:underline">
                    Buka Halaman Khusus Flash Sale &rarr;
                </a>
            </div>

            @include('admin.settings._flash_sale_fields')
        </div>

        {{-- 4. Tampilan Storefront --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
            <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider border-b border-slate-100 pb-3">
                4. Tampilan Etalase &amp; Status Toko
            </h2>
            <div>
                <label for="announcement_bar_text" class="block text-xs font-bold text-slate-700 mb-1.5">Teks Bilah Pengumuman Atas (Navbar)</label>
                <input type="text" id="announcement_bar_text" name="announcement_bar_text" value="{{ old('announcement_bar_text', $settings['announcement_bar_text']) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
            </div>
            <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
                <input type="checkbox" name="maintenance_mode" value="1" {{ old('maintenance_mode', $settings['maintenance_mode']) === '1' ? 'checked' : '' }} class="rounded border-slate-300 text-[#1B2A4A] focus:ring-[#1B2A4A]">
                <span class="text-xs font-semibold text-slate-700">Tandai Status Pemeliharaan Toko (Internal Flag)</span>
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-wider transition shadow-sm cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
