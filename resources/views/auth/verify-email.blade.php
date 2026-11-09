@extends('layout.app')

@section('title', 'Verifikasi Alamat Email Anda — FERVENT APPAREL')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-[#FBFBFB]">
    <div class="w-full max-w-lg bg-white rounded-3xl shadow-xl border border-slate-200/70 p-8 sm:p-10 text-center relative overflow-hidden">
        
        {{-- Background Soft Accent --}}
        <div class="absolute -top-12 -right-12 w-40 h-40 bg-blue-500/5 rounded-full blur-2xl pointer-events-none"></div>

        {{-- Icon Envelope / Security --}}
        <div class="mx-auto w-20 h-20 rounded-2xl bg-[#1B2A4A]/5 border border-[#1B2A4A]/10 flex items-center justify-center text-[#1B2A4A] mb-6 shadow-xs">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        {{-- Heading --}}
        <h1 class="text-2xl font-bold text-[#1B2A4A] tracking-tight mb-2">
            Verifikasi Alamat Email Anda
        </h1>

        <p class="text-sm text-slate-500 mb-6 leading-relaxed">
            Terima kasih telah bergabung di <strong>FERVENT APPAREL</strong>. Kami telah mengirimkan tautan verifikasi ke:
            <span class="block font-semibold text-slate-800 mt-1 bg-slate-50 py-1.5 px-3 rounded-lg border border-slate-200/80 break-all text-xs">
                {{ Auth::user()->email }}
            </span>
        </p>

        {{-- Alert Link Baru Terkirim --}}
        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-2 text-left">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Tautan verifikasi baru telah dikirimkan ke alamat email Anda.</span>
            </div>
        @endif

        {{-- Alert Sukses Global --}}
        @if (session('success'))
            <div class="mb-6 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-2 text-left">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-amber-50 border border-amber-200/80 rounded-2xl p-4 text-xs text-amber-900/90 text-left mb-6 space-y-1.5 leading-relaxed">
            <p class="font-bold flex items-center gap-1.5 text-amber-900">
                <svg class="w-4 h-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Mengapa email ini penting?
            </p>
            <p>Alamat email yang terverifikasi memastikan akun Anda aman dan menjadi satu-satunya jalur pemulihan identitas saat Anda <strong>lupa kata sandi</strong> atau memproses pesanan dan poin hadiah.</p>
        </div>

        <div class="space-y-3">
            {{-- Tombol Kirim Ulang Email --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0"
                >
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            {{-- Logout Option --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition"
                >
                    Keluar dan Masuk dengan Akun Lain
                </button>
            </form>
        </div>

        <p class="mt-8 text-[11px] text-slate-400">
            Tidak menerima email? Periksa folder <em>Spam</em> atau <em>Promosi</em> di akun email Anda.
        </p>

    </div>
</div>
@endsection
