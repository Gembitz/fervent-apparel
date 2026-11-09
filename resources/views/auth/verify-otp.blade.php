@extends('layout.app')

@section('title', 'Verifikasi Kode OTP — FERVENT APPAREL')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8 bg-[#FBFBFB]">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200/70 p-8 sm:p-10 text-center relative overflow-hidden"
         x-data="{
             otpDigits: ['', '', '', '', '', ''],
             get fullOtp() { return this.otpDigits.join('') },
             handleInput(e, index) {
                 const raw = e.target.value.replace(/[^0-9]/g, '');
                 if (!raw) {
                     this.otpDigits[index] = '';
                     return;
                 }

                 // Ambil angka terakhir jika pengguna mengetik di kotak yang sudah ada angka
                 this.otpDigits[index] = raw.slice(-1);

                 // Auto focus ke kotak berikutnya secara otomatis
                 if (index < 5) {
                     this.$nextTick(() => {
                         const nextInput = document.getElementById('otp-box-' + (index + 1));
                         if (nextInput) {
                             nextInput.focus();
                             nextInput.select();
                         }
                     });
                 }
             },
             handleKeyDown(e, index) {
                 if (e.key === 'Backspace') {
                     if (!this.otpDigits[index] && index > 0) {
                         // Jika kotak saat ini kosong, mundur ke kotak sebelumnya
                         this.$nextTick(() => {
                             const prevInput = document.getElementById('otp-box-' + (index - 1));
                             if (prevInput) {
                                 prevInput.focus();
                                 this.otpDigits[index - 1] = '';
                             }
                         });
                     } else {
                         this.otpDigits[index] = '';
                     }
                 } else if (e.key === 'ArrowLeft' && index > 0) {
                     document.getElementById('otp-box-' + (index - 1))?.focus();
                 } else if (e.key === 'ArrowRight' && index < 5) {
                     document.getElementById('otp-box-' + (index + 1))?.focus();
                 }
             },
             handlePaste(e) {
                 e.preventDefault();
                 const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                 if (pasted.length >= 6) {
                     for (let i = 0; i < 6; i++) {
                         this.otpDigits[i] = pasted[i];
                     }
                     this.$nextTick(() => {
                         document.getElementById('otp-box-5')?.focus();
                     });
                 }
             }
         }">

        {{-- Background Soft Accent --}}
        <div class="absolute -top-12 -right-12 w-40 h-40 bg-blue-500/5 rounded-full blur-2xl pointer-events-none"></div>

        {{-- Icon Shield / OTP --}}
        <div class="mx-auto w-16 h-16 rounded-2xl bg-[#1B2A4A]/5 border border-[#1B2A4A]/10 flex items-center justify-center text-[#1B2A4A] mb-5 shadow-xs">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>

        {{-- Heading --}}
        <h1 class="text-2xl font-bold text-[#1B2A4A] tracking-tight mb-2">
            Masukkan Kode OTP
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mb-6 leading-relaxed">
            Kode verifikasi 6-digit telah dikirimkan ke:
            <span class="block font-semibold text-slate-800 mt-1 bg-slate-50 py-1.5 px-3 rounded-lg border border-slate-200/80 break-all text-xs">
                {{ $email }}
            </span>
            <span class="block text-[11px] text-slate-400 mt-1">Masa berlaku kode: <strong>5 menit</strong></span>
        </p>

        {{-- Alert Notifikasi Status --}}
        @if (session('status'))
            <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-2 text-left">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2 text-left">
                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- Form Verifikasi OTP --}}
        <form action="{{ route('password.otp.verify') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="otp" :value="fullOtp">

            {{-- 6-Digit Pin Input Visual --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-3 text-center">
                    6 Digit Kode Verifikasi
                </label>
                <div class="flex justify-center gap-2 sm:gap-3" @paste="handlePaste">
                    <template x-for="(digit, idx) in otpDigits" :key="idx">
                        <input
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            :id="'otp-box-' + idx"
                            :value="digit"
                            @input="handleInput($event, idx)"
                            @keydown="handleKeyDown($event, idx)"
                            class="w-11 h-13 sm:w-12 sm:h-14 text-center text-xl sm:text-2xl font-bold text-[#1B2A4A] bg-slate-50 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/30 focus:border-[#2563EB] focus:bg-white transition"
                            :autofocus="idx === 0"
                        >
                    </template>
                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    :disabled="fullOtp.length !== 6"
                    class="w-full bg-[#1B2A4A] hover:bg-[#243B66] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg"
                >
                    Verifikasi Kode OTP
                </button>
            </div>
        </form>

        {{-- Kirim Ulang OTP --}}
        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col items-center gap-3">
            <form action="{{ route('password.otp.send') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" class="text-xs text-[#2563EB] hover:text-[#1D4ED8] font-semibold transition hover:underline">
                    Tidak menerima kode? Kirim Ulang OTP
                </button>
            </form>

            <a href="{{ route('password.request') }}" class="text-xs text-slate-400 hover:text-slate-600 transition">
                Gunakan alamat email lain
            </a>
        </div>

    </div>
</div>
@endsection

