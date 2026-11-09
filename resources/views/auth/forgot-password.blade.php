@extends('layout.app')

@section('title', 'Lupa Kata Sandi & Verifikasi OTP — FERVENT APPAREL')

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
                <span x-text="successMessage"></span>
            </div>

            {{-- ========================================================= --}}
            {{-- STEP 1: Pilih Opsi Pemulihan dengan Kode OTP --}}
            {{-- ========================================================= --}}
            <div x-show="step === 1">
                <div class="mb-6">
                    <h1 class="text-2xl lg:text-3xl font-bold text-[#1B2A4A] tracking-tight">
                        Lupa Kata Sandi?
                    </h1>
                    <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                        Pilih metode pengiriman kode OTP di bawah ini untuk memverifikasi kepemilikan akun Anda.
                    </p>
                </div>

                {{-- Pilihan Opsi Kode OTP (WhatsApp vs Email) --}}
                <div class="space-y-3 mb-5">
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
                        Pilih Metode Penerimaan OTP:
                    </label>

                    {{-- Option A: Kode OTP via WhatsApp / SMS --}}
                    <div
                        @click="otpMethod = 'whatsapp'; errorMessage = '';"
                        class="p-4 border-2 rounded-2xl cursor-pointer transition-all duration-200 flex items-start gap-3.5"
                        :class="otpMethod === 'whatsapp' ? 'border-[#1B2A4A] bg-blue-50/40 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'"
                    >
                        <div class="mt-0.5 w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition"
                             :class="otpMethod === 'whatsapp' ? 'border-[#1B2A4A] bg-[#1B2A4A]' : 'border-slate-300'">
                            <span class="w-2 h-2 rounded-full bg-white" x-show="otpMethod === 'whatsapp'"></span>
                        </div>
                        <div class="flex-grow">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-slate-800">Kode OTP via WhatsApp / SMS</span>
                                <span class="text-[10px] bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded-full">Instan</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Kode verifikasi 6-digit akan dikirimkan langsung ke nomor ponsel / WhatsApp Anda.
                            </p>
                        </div>
                        <svg class="w-6 h-6 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    {{-- Option B: Kode OTP via Email --}}
                    <div
                        @click="otpMethod = 'email'; errorMessage = '';"
                        class="p-4 border-2 rounded-2xl cursor-pointer transition-all duration-200 flex items-start gap-3.5"
                        :class="otpMethod === 'email' ? 'border-[#1B2A4A] bg-blue-50/40 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'"
                    >
                        <div class="mt-0.5 w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition"
                             :class="otpMethod === 'email' ? 'border-[#1B2A4A] bg-[#1B2A4A]' : 'border-slate-300'">
                            <span class="w-2 h-2 rounded-full bg-white" x-show="otpMethod === 'email'"></span>
                        </div>
                        <div class="flex-grow">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-slate-800">Kode OTP via Alamat Email</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Kode verifikasi 6-digit akan dikirimkan ke kotak masuk email yang terdaftar.
                            </p>
                        </div>
                        <svg class="w-6 h-6 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                {{-- Input Dinamis berdasarkan Opsi --}}
                <form @submit.prevent="sendOtp" class="space-y-4">
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5"
                            x-text="otpMethod === 'whatsapp' ? 'Nomor WhatsApp / Ponsel Terdaftar' : 'Alamat Email Terdaftar'"
                        ></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <template x-if="otpMethod === 'whatsapp'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </template>
                                <template x-if="otpMethod === 'email'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </template>
                            </div>
                            <input
                                :type="otpMethod === 'whatsapp' ? 'tel' : 'email'"
                                x-model="contactInput"
                                :placeholder="otpMethod === 'whatsapp' ? 'Contoh: 081234567890' : 'nama@email.com'"
                                required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                            >
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:shadow-[#1B2A4A]/30 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2"
                        >
                            <span x-show="!isLoading">Kirim Kode OTP</span>
                            <span x-show="isLoading" x-cloak class="flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                Mengirim Kode...
                            </span>
                        </button>
                    </div>
                </form>

                {{-- Back to Login Link --}}
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#1B2A4A] transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Halaman Masuk
                    </a>
                </div>
            </div>

            {{-- ========================================================= --}}
            {{-- STEP 2: Masukkan Kode OTP --}}
            {{-- ========================================================= --}}
            <div x-show="step === 2" x-cloak>
                <div class="mb-6">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold mb-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Langkah 2 dari 3</span>
                    </div>

                    <h1 class="text-2xl lg:text-3xl font-bold text-[#1B2A4A] tracking-tight">
                        Masukkan Kode OTP
                    </h1>
                    <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                        Kode 6-digit verifikasi telah dikirimkan ke
                        <strong class="text-slate-800" x-text="contactInput"></strong>
                        via <span class="capitalize font-semibold text-slate-800" x-text="otpMethod"></span>.
                    </p>
                </div>

                {{-- Kotak Masukan OTP (6 Digit) --}}
                <div class="my-6">
                    <div class="flex items-center justify-between gap-2 sm:gap-3 max-w-sm mx-auto" @paste="handleOtpPaste($event)">
                        <template x-for="(digit, idx) in otpDigits" :key="idx">
                            <input
                                :id="'otp-' + idx"
                                type="text"
                                inputmode="numeric"
                                maxlength="1"
                                :value="digit"
                                @input="handleOtpInput($event, idx)"
                                @keydown="handleOtpKeydown($event, idx)"
                                class="w-11 h-13 sm:w-12 sm:h-14 text-center text-xl font-bold text-[#1B2A4A] bg-slate-50 border-2 border-slate-200 rounded-xl focus:border-[#1B2A4A] focus:bg-white focus:outline-hidden transition shadow-xs"
                            >
                        </template>
                    </div>

                    {{-- Demo Helper Banner untuk Simulasi --}}
                    <div class="mt-4 p-3 bg-blue-50/70 border border-blue-200/70 rounded-xl text-center text-xs text-blue-900">
                        <span>Kode OTP Demo: </span>
                        <strong class="tracking-widest font-mono text-sm" x-text="mockOtpCode"></strong>
                        <button
                            type="button"
                            @click="fillMockOtp"
                            class="ml-2 px-2 py-0.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-[11px] font-medium transition"
                        >
                            Isi Otomatis
                        </button>
                    </div>
                </div>

                {{-- Timer Countdown & Resend --}}
                <div class="text-center text-xs text-slate-500 my-4">
                    <span x-show="!canResend">
                        Kirim ulang kode dalam <strong class="text-slate-800 font-mono">00:<span x-text="timer < 10 ? '0' + timer : timer"></span></strong>
                    </span>
                    <button
                        type="button"
                        x-show="canResend"
                        @click="resendOtp"
                        class="text-[#2563EB] hover:text-[#1D4ED8] font-semibold underline decoration-[#2563EB]/40 hover:decoration-[#2563EB] transition"
                    >
                        Kirim Ulang Kode OTP
                    </button>
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-3 pt-2">
                    <button
                        type="button"
                        @click="verifyOtp"
                        :disabled="isLoading"
                        class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:shadow-[#1B2A4A]/30 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2"
                    >
                        <span x-show="!isLoading">Verifikasi OTP</span>
                        <span x-show="isLoading" x-cloak class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            Memverifikasi...
                        </span>
                    </button>

                    <button
                        type="button"
                        @click="step = 1; errorMessage = '';"
                        class="w-full py-2.5 text-xs text-slate-600 hover:text-slate-900 font-medium transition text-center"
                    >
                        Ganti nomor / alamat email
                    </button>
                </div>
            </div>

            {{-- ========================================================= --}}
            {{-- STEP 3: Buat Kata Sandi Baru --}}
            {{-- ========================================================= --}}
            <div x-show="step === 3" x-cloak>
                <div class="mb-6">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold mb-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>OTP Terverifikasi</span>
                    </div>

                    <h1 class="text-2xl lg:text-3xl font-bold text-[#1B2A4A] tracking-tight">
                        Buat Kata Sandi Baru
                    </h1>
                    <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                        Silakan buat kata sandi baru yang kuat untuk melindungi akun FERVENT APPAREL Anda.
                    </p>
                </div>

                <form @submit.prevent="handleResetPassword" class="space-y-4">
                    {{-- Input Kata Sandi Baru --}}
                    <div>
                        <label for="new_password" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input
                                :type="showNewPassword ? 'text' : 'password'"
                                id="new_password"
                                x-model="newPassword"
                                placeholder="Minimal 8 karakter"
                                required
                                class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                            >
                            <button
                                type="button"
                                @click="showNewPassword = !showNewPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition"
                            >
                                <svg x-show="!showNewPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showNewPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Input Konfirmasi Kata Sandi Baru --}}
                    <div>
                        <label for="confirm_password" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <input
                                :type="showConfirmPassword ? 'text' : 'password'"
                                id="confirm_password"
                                x-model="confirmPassword"
                                placeholder="Ulangi kata sandi baru"
                                required
                                class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                            >
                            <button
                                type="button"
                                @click="showConfirmPassword = !showConfirmPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition"
                            >
                                <svg x-show="!showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showConfirmPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Panduan Kata Sandi --}}
                    <div class="text-[11px] text-slate-500 space-y-1 bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                        <span class="font-semibold text-slate-700 block">Saran Keamanan:</span>
                        <div class="flex items-center gap-1.5" :class="newPassword.length >= 8 ? 'text-emerald-600 font-medium' : 'text-slate-500'">
                            <span x-text="newPassword.length >= 8 ? '✓' : '•'"></span> Minimal 8 karakter
                        </div>
                        <div class="flex items-center gap-1.5" :class="newPassword && newPassword === confirmPassword ? 'text-emerald-600 font-medium' : 'text-slate-500'">
                            <span x-text="newPassword && newPassword === confirmPassword ? '✓' : '•'"></span> Konfirmasi kata sandi cocok
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:shadow-[#1B2A4A]/30 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2"
                        >
                            <span x-show="!isLoading">Simpan Kata Sandi Baru</span>
                            <span x-show="isLoading" x-cloak class="flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- ========================================================= --}}
            {{-- STEP 4: Sukses / Selesai --}}
            {{-- ========================================================= --}}
            <div x-show="step === 4" x-cloak class="text-center py-6">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-[#1B2A4A] tracking-tight">
                    Kata Sandi Berhasil Diperbarui!
                </h2>
                <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">
                    Kata sandi baru Anda telah berhasil disimulasikan. Silakan masuk kembali menggunakan kata sandi yang baru saja Anda buat.
                </p>

                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a
                        href="{{ route('login') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold tracking-widest uppercase rounded-xl transition duration-200 shadow-md shadow-[#1B2A4A]/20"
                    >
                        Masuk ke Akun
                    </a>
                    <button
                        type="button"
                        @click="step = 1; contactInput = ''; otpDigits = ['', '', '', '', '', '']; newPassword = ''; confirmPassword = '';"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200 rounded-xl transition duration-200"
                    >
                        Coba Demo Lagi
                    </button>
                </div>
            </div>

            {{-- Footer Note --}}
            <p class="mt-6 text-center text-[11px] text-slate-400 leading-relaxed">
                Butuh bantuan lebih lanjut? Hubungi
                <a href="#" class="text-slate-600 hover:text-[#1B2A4A] underline">Tim Customer Care FERVENT</a>.
            </p>
        </div>

    </div>
</div>
@endsection

