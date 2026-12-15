@extends('layout.app')

@section('title', 'Daftar Akun — FERVENT APPAREL')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8 bg-[#FBFBFB]">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col lg:flex-row border border-slate-200/70"
         x-data="{
             showPassword: false,
             showConfirmPassword: false,
             agreeTerms: false,
             promoNewsletter: true,
             submitted: false,
             fullName: '',
             email: '',
             phone: '',
             password: '',
             passwordConfirmation: '',
             errorMessage: '',

             handleRegister(event) {
                 this.errorMessage = '';
                 if (!this.fullName.trim()) {
                     this.errorMessage = 'Silakan masukkan nama lengkap Anda.';
                     event.preventDefault();
                     return;
                 }
                 const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                 if (!this.email.trim()) {
                     this.errorMessage = 'Silakan masukkan alamat email Anda.';
                     event.preventDefault();
                     return;
                 }
                 if (!emailRegex.test(this.email.trim())) {
                     this.errorMessage = 'Format alamat email tidak valid (contoh: nama@email.com).';
                     event.preventDefault();
                     return;
                 }
                 if (!this.password || this.password.length < 8) {
                     this.errorMessage = 'Kata sandi minimal harus terdiri dari 8 karakter.';
                     event.preventDefault();
                     return;
                 }
                 if (this.password !== this.passwordConfirmation) {
                     this.errorMessage = 'Konfirmasi kata sandi tidak cocok dengan kata sandi.';
                     event.preventDefault();
                     return;
                 }
                 if (!this.agreeTerms) {
                     this.errorMessage = 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.';
                     event.preventDefault();
                     return;
                 }

                 // Form valid, biarkan submit ke backend Laravel
             }
         }">

        {{-- Panel Kiri: Visual Branding Editorial --}}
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

                {{-- Exclusive Club Badge Icon --}}
                <div class="mb-6 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-full border-2 border-white/20 flex items-center justify-center backdrop-blur-xs bg-white/5 shadow-inner">
                        <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 004.07 7m0 0a8 8 0 00-.07 1"/>
                        </svg>
                    </div>
                </div>

                {{-- Tagline --}}
                <blockquote class="text-lg font-serif italic text-white/80 leading-relaxed max-w-xs mx-auto">
                    "Fashion is the armor to survive the reality of everyday life."
                </blockquote>
                <p class="mt-2 text-xs text-white/40 tracking-widest uppercase font-sans">
                    — Bill Cunningham
                </p>

                {{-- Member Perks Highlights --}}
                <div class="mt-8 text-left bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm space-y-2.5">
                    <div class="flex items-center gap-3 text-xs text-white/90">
                        <div class="w-5 h-5 rounded-full bg-[#2563EB]/40 flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span>Diskon <strong>15% OFF</strong> untuk pesanan pertama Anda</span>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-white/90">
                        <div class="w-5 h-5 rounded-full bg-[#2563EB]/40 flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span>Akses <em>Early Access</em> untuk rilis koleksi musiman</span>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-white/90">
                        <div class="w-5 h-5 rounded-full bg-[#2563EB]/40 flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span>Kemudahan lacak pesanan dan simpan wishlist favorit</span>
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

        {{-- Panel Kanan: Form Pendaftaran Akun --}}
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

            {{-- State 1: Form Pendaftaran --}}
            <div x-show="!submitted">
                {{-- Heading --}}
                <div class="mb-6">
                    <h1 class="text-2xl lg:text-3xl font-bold text-[#1B2A4A] tracking-tight">
                        Daftar Akun Baru
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="text-[#2563EB] hover:text-[#1D4ED8] font-semibold transition underline decoration-[#2563EB]/30 hover:decoration-[#2563EB]">
                            Masuk di Sini
                        </a>
                    </p>
                </div>

                {{-- Alert Error dari Backend Laravel --}}
                @if ($errors->any())
                    <div class="mb-4 p-3.5 bg-red-50 border border-red-200/90 text-red-700 text-xs rounded-xl flex items-start gap-2.5 shadow-xs">
                        <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div>
                            <strong class="font-bold block">Peringatan:</strong>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                {{-- Alert Error jika validasi client-side gagal --}}
                <div x-show="errorMessage" x-cloak class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span x-text="errorMessage"></span>
                </div>

                {{-- Form Register --}}
                <form action="{{ route('register.post') }}" method="POST" @submit="handleRegister($event)" class="space-y-4">
                    @csrf
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="reg_name" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Nama Lengkap
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input
                                type="text"
                                id="reg_name"
                                name="name"
                                value="{{ old('name') }}"
                                x-model="fullName"
                                placeholder="Contoh: Jessica Pratama"
                                required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                            >
                        </div>
                    </div>

                    {{-- Alamat Email --}}
                    <div>
                        <label for="reg_email" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input
                                type="email"
                                id="reg_email"
                                name="email"
                                value="{{ old('email') }}"
                                x-model="email"
                                placeholder="nama@email.com"
                                required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                            >
                        </div>
                    </div>

                    {{-- Nomor WhatsApp / Telepon --}}
                    <div>
                        <label for="reg_phone" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Nomor WhatsApp / Ponsel <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <input
                                type="tel"
                                id="reg_phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                x-model="phone"
                                placeholder="0812-3456-7890"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                            >
                        </div>
                    </div>

                    {{-- Grid Sandi & Konfirmasi Sandi --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        {{-- Kata Sandi --}}
                        <div>
                            <label for="reg_password" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Kata Sandi
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    id="reg_password"
                                    name="password"
                                    x-model="password"
                                    placeholder="Min. 8 karakter"
                                    required
                                    class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB] transition duration-200"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition"
                                >
                                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Konfirmasi Kata Sandi --}}
                        <div>
                            <label for="reg_password_confirmation" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Ulangi Kata Sandi
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                                <input
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    id="reg_password_confirmation"
                                    name="password_confirmation"
                                    x-model="passwordConfirmation"
                                    placeholder="Ulangi sandi"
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
                    </div>

                    {{-- Checkboxes Ketentuan & Newsletter --}}
                    <div class="space-y-2 pt-1">
                        <label class="flex items-start cursor-pointer select-none">
                            <input
                                type="checkbox"
                                x-model="agreeTerms"
                                required
                                class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB]/25 cursor-pointer"
                            >
                            <span class="ml-2.5 text-xs text-slate-600 leading-relaxed">
                                Saya menyetujui
                                <a href="#" class="text-[#1B2A4A] font-semibold underline decoration-slate-300 hover:decoration-[#1B2A4A]">Syarat & Ketentuan</a>
                                serta
                                <a href="#" class="text-[#1B2A4A] font-semibold underline decoration-slate-300 hover:decoration-[#1B2A4A]">Kebijakan Privasi</a>
                                FERVENT APPAREL.
                            </span>
                        </label>

                        <label class="flex items-start cursor-pointer select-none">
                            <input
                                type="checkbox"
                                x-model="promoNewsletter"
                                class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB]/25 cursor-pointer"
                            >
                            <span class="ml-2.5 text-xs text-slate-500 leading-relaxed">
                                Dapatkan info diskon eksklusif dan pemberitahuan rilis koleksi baru melalui email.
                            </span>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:shadow-[#1B2A4A]/30 hover:-translate-y-0.5 active:translate-y-0 focus:outline-hidden focus:ring-2 focus:ring-[#1B2A4A]/40"
                        >
                            Daftar Akun
                        </button>
                    </div>
                </form>

                {{-- Divider --}}
                <div class="my-5 flex items-center">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="mx-3 text-[11px] text-slate-400 font-semibold uppercase tracking-wider">atau daftar dengan</span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>

                {{-- Social Register Buttons --}}
                <div class="grid grid-cols-2 gap-3">
                    {{-- Google --}}
                    <a
                        href="{{ route('auth.google') }}"
                        class="inline-flex items-center justify-center gap-2 py-2.5 px-3 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-200 shadow-xs"
                    >
                        <svg class="w-4 h-4 shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        <span>Google</span>
                    </a>

                    {{-- Facebook --}}
                    <button
                        type="button"
                        class="inline-flex items-center justify-center gap-2 py-2.5 px-3 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-200 shadow-xs"
                    >
                        <svg class="w-4 h-4 text-[#1877F2] shrink-0" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span>Facebook</span>
                    </button>
                </div>
            </div>

            {{-- State 2: Registrasi Berhasil (Simulasi Mockup) --}}
            <div x-show="submitted" x-cloak class="text-center py-6">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-[#1B2A4A] tracking-tight">
                    Pendaftaran Berhasil!
                </h2>
                <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">
                    Selamat datang di <strong class="text-slate-800">FERVENT APPAREL</strong>, <span x-text="fullName" class="font-semibold text-[#1B2A4A]"></span>! Akun Anda telah berhasil disimulasikan.
                </p>

                <div class="mt-6 p-4 bg-slate-50 border border-slate-200 rounded-2xl text-left max-w-sm mx-auto text-xs space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span class="font-medium">Email:</span>
                        <span class="font-semibold text-slate-800" x-text="email"></span>
                    </div>
                    <div class="flex justify-between text-slate-600" x-show="phone">
                        <span class="font-medium">Telepon:</span>
                        <span class="font-semibold text-slate-800" x-text="phone"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span class="font-medium">Status:</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                            Aktif (Demo Mode)
                        </span>
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a
                        href="{{ route('login') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold tracking-widest uppercase rounded-xl transition duration-200 shadow-md shadow-[#1B2A4A]/20"
                    >
                        Masuk Sekarang
                    </a>
                    <button
                        type="button"
                        @click="submitted = false"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200 rounded-xl transition duration-200"
                    >
                        Kembali ke Form
                    </button>
                </div>
            </div>

            {{-- Footer Note --}}
            <p class="mt-6 text-center text-[11px] text-slate-400 leading-relaxed">
                FERVENT APPAREL menjamin kerahasiaan data Anda sesuai dengan standar keamanan industri mode internasional.
            </p>
        </div>

    </div>
</div>
@endsection

