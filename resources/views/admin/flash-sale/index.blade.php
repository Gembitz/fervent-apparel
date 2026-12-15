@extends('admin.layouts.app')

@section('title', 'Jadwal Flash Sale — Admin FERVENT APPAREL')

@section('breadcrumb')
    <span class="text-[#1B2A4A] font-semibold">Jadwal Flash Sale</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Pengaturan Waktu Flash Sale</h1>
            <p class="text-sm text-slate-500 mt-0.5">Atur waktu mulai, waktu berakhir, judul sesi, atau jeda sementara halaman Flash Sale toko.</p>
        </div>
        <a href="{{ route('sale.index') }}" target="_blank" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-[#1B2A4A] text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl transition shrink-0">
            Lihat Halaman Flash Sale &rarr;
        </a>
    </div>

    {{-- Live Status Card --}}
    @php
        $badgeStyle = match($statusKey) {
            'active' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
            'upcoming' => 'bg-amber-50 border-amber-200 text-amber-800',
            'ended' => 'bg-slate-100 border-slate-200 text-slate-700',
            default => 'bg-rose-50 border-rose-200 text-rose-700',
        };
    @endphp
    <div class="rounded-2xl border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $badgeStyle }}">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider opacity-80 block">Status Flash Sale Saat Ini</span>
            <p class="text-base font-extrabold mt-0.5">{{ $statusLabel }}</p>
        </div>
        <div class="text-xs font-medium space-y-0.5 sm:text-right">
            <p>Mulai: <strong>{{ $startAt ? $startAt->format('d M Y, H:i') . ' WIB' : 'Langsung aktif (default)' }}</strong></p>
            <p>Berakhir: <strong>{{ $endAt ? $endAt->format('d M Y, H:i') . ' WIB' : 'Timer otomatis 6 jam 42 menit (default)' }}</strong></p>
        </div>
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

    <form action="{{ route('admin.flash-sale.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
        @csrf
        @method('PUT')

        <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider border-b border-slate-100 pb-3">
            Konfigurasi Jadwal &amp; Durasi (WIB / Asia/Jakarta)
        </h2>

        @include('admin.settings._flash_sale_fields')

        <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.settings.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#1B2A4A] transition">
                &larr; Ke Pengaturan Toko Lengkap
            </a>
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-wider transition shadow-sm cursor-pointer">
                Simpan Jadwal Flash Sale
            </button>
        </div>
    </form>
</div>
@endsection
