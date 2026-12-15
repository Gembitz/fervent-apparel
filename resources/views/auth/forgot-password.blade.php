@extends('layout.app')

@section('title', 'Lupa Kata Sandi — FERVENT APPAREL')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8 bg-[#FBFBFB]">
    <div
        class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col lg:flex-row border border-slate-200/70"
        x-data="{
            step: 1, // 1: Pilih Metode & Kontak, 2: Input OTP, 3: Password Baru, 4: Selesai
            otpMethod: 'whatsapp', // 'whatsapp' atau 'email'
            contactInput: '',
            otpDigits: ['', '', '', '', '', ''],
            mockOtpCode: '729415',
            timer: 60,
            timerInterval: null,
            canResend: false,
            newPassword: '',
            confirmPassword: '',
            showNewPassword: false,
            showConfirmPassword: false,
            errorMessage: '',
            successMessage: '',
            isLoading: false,

            startOtpTimer() {
                this.timer = 60;
                this.canResend = false;
                if (this.timerInterval) clearInterval(this.timerInterval);
                this.timerInterval = setInterval(() => {
                    if (this.timer > 0) {
                        this.timer--;
                    } else {
                        this.canResend = true;
                        clearInterval(this.timerInterval);
                    }
                }, 1000);
            },

            sendOtp() {
                this.errorMessage = '';
                const cleanInput = this.contactInput.trim();
                if (!cleanInput) {
                    this.errorMessage = this.otpMethod === 'whatsapp'
                        ? 'Harap masukkan nomor WhatsApp Anda.'
                        : 'Harap masukkan alamat email Anda.';
                    return;
                }

                // Cek apakah akun terdaftar di localStorage
                let users = [];
                try {
                    users = JSON.parse(localStorage.getItem('fervent_users') || '[]');
                } catch (e) {
                    users = [];
                }

                const lowerInput = cleanInput.toLowerCase();
                const userFound = users.some(u =>
                    (this.otpMethod === 'email' && u.email && u.email.toLowerCase() === lowerInput) ||
                    (this.otpMethod === 'whatsapp' && u.phone && u.phone.replace(/[^0-9]/g, '') === cleanInput.replace(/[^0-9]/g, ''))
                ) || (lowerInput === 'user@fervent.com' || cleanInput.replace(/[^0-9]/g, '') === '081234567890');

                if (!userFound) {
                    this.errorMessage = this.otpMethod === 'whatsapp'
                        ? 'Nomor WhatsApp / telepon ini belum terdaftar.'
                        : 'Alamat email ini belum terdaftar di sistem.';
                    return;
                }

                this.isLoading = true;
                setTimeout(() => {
                    this.isLoading = false;
                    this.step = 2;
                    this.otpDigits = ['', '', '', '', '', ''];
                    this.startOtpTimer();
                    this.$nextTick(() => {
                        const firstInput = document.getElementById('otp-0');
                        if (firstInput) firstInput.focus();
                    });
                }, 600);
            },

            handleOtpInput(event, index) {
                const val = event.target.value.replace(/[^0-9]/g, '');
                this.otpDigits[index] = val ? val.slice(-1) : '';

                if (this.otpDigits[index] && index < 5) {
                    const nextInput = document.getElementById('otp-' + (index + 1));
                    if (nextInput) nextInput.focus();
                }
            },

            handleOtpKeydown(event, index) {
                if (event.key === 'Backspace' && !this.otpDigits[index] && index > 0) {
                    const prevInput = document.getElementById('otp-' + (index - 1));
                    if (prevInput) prevInput.focus();
                }
            },

            handleOtpPaste(event) {
                event.preventDefault();
                const pastedData = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                if (pastedData) {
                    for (let i = 0; i < 6; i++) {
                        this.otpDigits[i] = pastedData[i] || '';
                    }
                    const lastFilled = Math.min(pastedData.length - 1, 5);
                    const targetInput = document.getElementById('otp-' + lastFilled);
                    if (targetInput) targetInput.focus();
                }
            },

            resendOtp() {
                if (!this.canResend) return;
                this.startOtpTimer();
                this.successMessage = 'Kode OTP baru telah berhasil dikirim ulang!';
                setTimeout(() => {
                    this.successMessage = '';
                }, 4000);
            },

            fillMockOtp() {
                const code = this.mockOtpCode.split('');
                for (let i = 0; i < 6; i++) {
                    this.otpDigits[i] = code[i] || '';
                }
            },

            verifyOtp() {
                this.errorMessage = '';
                const fullCode = this.otpDigits.join('');
                if (fullCode.length < 6) {
                    this.errorMessage = 'Silakan masukkan 6 digit kode OTP secara lengkap.';
                    return;
                }

                this.isLoading = true;
                setTimeout(() => {
                    this.isLoading = false;
                    this.step = 3;
                }, 600);
            },

            handleResetPassword() {
                this.errorMessage = '';
                if (!this.newPassword || this.newPassword.length < 8) {
                    this.errorMessage = 'Kata sandi baru harus minimal 8 karakter.';
                    return;
                }
                if (this.newPassword !== this.confirmPassword) {
                    this.errorMessage = 'Konfirmasi kata sandi tidak sesuai.';
                    return;
                }

                this.isLoading = true;
                setTimeout(() => {
                    this.isLoading = false;

                    // Perbarui kata sandi pengguna di localStorage
                    try {
                        let users = JSON.parse(localStorage.getItem('fervent_users') || '[]');
                        const cleanInput = this.contactInput.trim();
                        const lowerInput = cleanInput.toLowerCase();
                        const idx = users.findIndex(u =>
                            (u.email && u.email.toLowerCase() === lowerInput) ||
                            (u.phone && u.phone.replace(/[^0-9]/g, '') === cleanInput.replace(/[^0-9]/g, ''))
                        );
                        if (idx !== -1) {
                            users[idx].password = this.newPassword;
                            localStorage.setItem('fervent_users', JSON.stringify(users));
                        }
                    } catch (e) {
                        console.error('Gagal update sandi di localStorage:', e);
                    }

                    this.step = 4;
                }, 700);
            }
        }"
    >

        {{-- Panel Kiri: Visual Editorial & Security Assurance --}}
        <div class="relative hidden lg:flex lg:w-1/2 items-center justify-center bg-gradient-to-br from-[#1B2A4A] via-[#243B66] to-[#101B30] overflow-hidden select-none">
            {{-- Decorative Circles --}}
            <div class="absolute -top-20 -left-20 w-72 h-72 bg-white/5 rounded-full blur-xl pointer-events-none"></div>
            <div class="absolute -bottom-28 -right-28 w-96 h-96 bg-[#2563EB]/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 border border-white/10 rounded-full pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 border border-white/5 rounded-full pointer-events-none"></div>

            {{-- Content Container --}}
            <div class="relative z-10 text-center px-10 py-16 max-w-md">
                {{-- Brand Logo --}}
                <a href="{{ url('/') }}" class="inline-block group mb-8 text-center">
                    <h2 class="text-3xl font-extrabold tracking-[0.3em] text-white uppercase group-hover:text-blue-200 transition">
                        FERVENT
                    </h2>
                    <span class="block text-[10px] tracking-[0.5em] text-white/50 uppercase mt-1 font-semibold group-hover:text-white/70 transition">
                        APPAREL
                    </span>
                </a>

                {{-- Shield Security Icon --}}
                <div class="mb-6 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-full border-2 border-white/20 flex items-center justify-center backdrop-blur-xs bg-white/5 shadow-inner">
                        <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>

                {{-- Quote --}}
                <blockquote class="text-lg font-serif italic text-white/80 leading-relaxed max-w-xs mx-auto">
                    "Simplicity is the keynote of all true elegance."
                </blockquote>
                <p class="mt-2 text-xs text-white/40 tracking-widest uppercase font-sans">
                    — Coco Chanel
                </p>

                {{-- Security Steps Indicator --}}
                <div class="mt-8 text-left bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm space-y-3">
                    <div class="flex items-center gap-3 text-xs" :class="step >= 1 ? 'text-white font-semibold' : 'text-white/50'">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px]" :class="step > 1 ? 'bg-emerald-500 text-white' : (step === 1 ? 'bg-blue-600 text-white ring-2 ring-blue-300' : 'bg-white/10 text-white/60')">
                            <span x-show="step <= 1">1</span>
                            <svg x-show="step > 1" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Pilih Jalur & Kirim OTP</span>
                    </div>

                    <div class="flex items-center gap-3 text-xs" :class="step >= 2 ? 'text-white font-semibold' : 'text-white/50'">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px]" :class="step > 2 ? 'bg-emerald-500 text-white' : (step === 2 ? 'bg-blue-600 text-white ring-2 ring-blue-300' : 'bg-white/10 text-white/60')">
                            <span x-show="step <= 2">2</span>
                            <svg x-show="step > 2" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Verifikasi 6-Digit OTP</span>
                    </div>

                    <div class="flex items-center gap-3 text-xs" :class="step >= 3 ? 'text-white font-semibold' : 'text-white/50'">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px]" :class="step > 3 ? 'bg-emerald-500 text-white' : (step === 3 ? 'bg-blue-600 text-white ring-2 ring-blue-300' : 'bg-white/10 text-white/60')">
                            <span x-show="step <= 3">3</span>
                            <svg x-show="step > 3" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Buat Kata Sandi Baru</span>
                    </div>
                </div>

                {{-- Dots Decoration --}}
                <div class="mt-8 flex items-center justify-center gap-2">
                    <span class="w-2 h-2 bg-white/40 rounded-full"></span>
                    <span class="w-8 h-2 bg-[#2563EB]/70 rounded-full"></span>
                    <span class="w-2 h-2 bg-white/40 rounded-full"></span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Wizard Form Lupa Password --}}
        <div class="w-full lg:w-1/2 p-6 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">

            {{-- Mobile Brand Header --}}
            <div class="lg:hidden text-center mb-6">
                <a href="{{ url('/') }}" class="inline-block">
                    <h2 class="text-2xl font-extrabold tracking-[0.25em] text-[#1B2A4A] uppercase">FERVENT</h2>
                    <span class="block text-[9px] tracking-[0.45em] text-slate-400 uppercase -mt-0.5 font-semibold">APPAREL</span>
                </a>
            </div>

            {{-- Notification Prototype Banner --}}
            <div class="mb-4 inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 border border-slate-200/80 rounded-xl text-[11px] text-slate-600">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                <span>Selamat Berbelanja </span>
            </div>

            {{-- Alert Error Global --}}
            <div x-show="errorMessage" x-cloak class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-text="errorMessage"></span>
            </div>

            {{-- Alert Success Global --}}
            <div x-show="successMessage" x-cloak class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        {{-- @endif --}}

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2 text-left">
                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- Form Request OTP --}}
        <form action="{{ route('password.otp.send') }}" method="POST" class="space-y-4 text-left">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                    Alamat Email Terdaftar
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@email.com"
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 focus:ring-[#2563EB]/25 focus:border-[#2563EB] rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 transition duration-200"
                    >
                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0"
                >
                    Kirim Kode OTP
                </button>
            </div>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-[#1B2A4A] font-medium transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Halaman Masuk
            </a>
        </div>

    </div>
</div>
@endsection
