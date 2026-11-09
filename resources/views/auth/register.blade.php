@extends('layout.app')

@section('title', 'Daftar Akun Baru — FERVENT APPAREL')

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

             handleRegister() {
                 this.errorMessage = '';
                 if (!this.fullName.trim()) {
                     this.errorMessage = 'Silakan masukkan nama lengkap Anda.';
                     return;
                 }
                 const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                 if (!this.email.trim()) {
                     this.errorMessage = 'Silakan masukkan alamat email Anda.';
                     return;
                 }
                 if (!emailRegex.test(this.email.trim())) {
                     this.errorMessage = 'Format alamat email tidak valid (contoh: nama@email.com).';
                     return;
                 }
                 if (!this.password || this.password.length < 8) {
                     this.errorMessage = 'Kata sandi minimal harus terdiri dari 8 karakter.';
                     return;
                 }
                 if (this.password !== this.passwordConfirmation) {
                     this.errorMessage = 'Konfirmasi kata sandi tidak cocok dengan kata sandi.';
                     return;
                 }
                 if (!this.agreeTerms) {
                     this.errorMessage = 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.';
                     return;
                 }

                 // Simpan akun ke localStorage (simulasi penyimpanan frontend tanpa database)
                 try {
                     let users = JSON.parse(localStorage.getItem('fervent_users') || '[]');
                     const cleanEmail = this.email.trim().toLowerCase();

                     // Cek jika email sudah terdaftar
                     const existingUser = users.find(u => u.email === cleanEmail);
                     if (existingUser) {
                         this.errorMessage = 'Alamat email ini sudah terdaftar. Silakan gunakan alamat email lain atau masuk ke akun Anda.';
                         return;
                     }

                     users.push({
                         fullName: this.fullName.trim(),
                         email: cleanEmail,
                         phone: this.phone.trim(),
                         password: this.password,
                         registeredAt: new Date().toISOString()
                     });
                     localStorage.setItem('fervent_users', JSON.stringify(users));
                 } catch (e) {
                     console.error('Penyimpanan lokal error:', e);
                 }

                 // Tampilkan layar pendaftaran berhasil
                 this.submitted = true;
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

                {{-- Member Privileges Box --}}
                <div class="bg-white/5 backdrop-blur-xs border border-white/10 rounded-2xl p-6 text-left space-y-4 mb-6 shadow-inner">
                    <p class="text-xs font-bold uppercase tracking-widest text-blue-200 text-center">Keuntungan Anggota Eksklusif</p>
                    
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-[#2563EB]/30 flex items-center justify-center shrink-0 mt-0.5 text-blue-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-xs text-white/80 leading-relaxed"><strong class="text-white">Poin Hadiah & Reward:</strong> Dapatkan poin setiap transaksi untuk potongan belanja berikutnya.</p>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-[#2563EB]/30 flex items-center justify-center shrink-0 mt-0.5 text-blue-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-xs text-white/80 leading-relaxed"><strong class="text-white">Akses Rilis Lebih Awal:</strong> Dapatkan akses duluan untuk koleksi limited editorial & promo eksklusif.</p>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-[#2563EB]/30 flex items-center justify-center shrink-0 mt-0.5 text-blue-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-xs text-white/80 leading-relaxed"><strong class="text-white">Checkout Cepat & Riwayat:</strong> Simpan preferensi pengiriman dan lacak setiap pesanan secara real-time.</p>
                    </div>
                </div>

                {{-- Tagline --}}
                <blockquote class="text-sm font-serif italic text-white/70 leading-relaxed max-w-xs mx-auto">
                    "Elevate your signature aesthetic with contemporary timeless craftsmanship."
                </blockquote>

                {{-- Dots Decoration --}}
                <div class="mt-8 flex items-center justify-center gap-2">
                    <span class="w-2 h-2 bg-white/40 rounded-full"></span>
                    <span class="w-8 h-2 bg-[#2563EB]/70 rounded-full"></span>
                    <span class="w-2 h-2 bg-white/40 rounded-full"></span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Registrasi --}}
        <div class="w-full lg:w-1/2 p-6 sm:p-10 lg:p-12 flex flex-col justify-center bg-white" 
             x-data="{ 
                 showPassword: false, 
                 showConfirmPassword: false,
                 password: '',
                 confirmPassword: '',
                 get hasLength() { return this.password.length >= 8 },
                 get hasMixed() { return /[a-z]/.test(this.password) && /[A-Z]/.test(this.password) },
                 get hasNumber() { return /[0-9]/.test(this.password) },
                 get hasSymbol() { return /[^a-zA-Z0-9]/.test(this.password) }
             }">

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
            @if ($errors->any())
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Form Registrasi --}}
            <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                @csrf

                {{-- Full Name --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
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
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Contoh: Jessica Wijaya"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border @error('name') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-200 focus:ring-[#2563EB]/25 focus:border-[#2563EB] @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 transition duration-200"
                        >
                    </div>
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email Address --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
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
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border @error('email') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-200 focus:ring-[#2563EB]/25 focus:border-[#2563EB] @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 transition duration-200"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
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
                            id="password"
                            name="password"
                            x-model="password"
                            required
                            placeholder="Minimal 8 karakter unik"
                            class="w-full pl-10 pr-11 py-2.5 bg-slate-50 border @error('password') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-200 focus:ring-[#2563EB]/25 focus:border-[#2563EB] @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 transition duration-200"
                        >
                        {{-- Toggle Password Visibility --}}
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                            title="Tampilkan / Sembunyikan Sandi"
                        >
                            <svg x-show="!showPassword" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Live Password Strength Checklist --}}
                    <div class="mt-2 grid grid-cols-2 gap-1 text-[11px] text-slate-500 bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                        <div class="flex items-center gap-1.5" :class="hasLength ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Min. 8 karakter</span>
                        </div>
                        <div class="flex items-center gap-1.5" :class="hasMixed ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Huruf besar & kecil</span>
                        </div>
                        <div class="flex items-center gap-1.5" :class="hasNumber ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Minimal 1 angka</span>
                        </div>
                        <div class="flex items-center gap-1.5" :class="hasSymbol ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simbol (@, $, !, %, dll)</span>
                        </div>
                    </div>

                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <input
                            :type="showConfirmPassword ? 'text' : 'password'"
                            id="password_confirmation"
                            name="password_confirmation"
                            x-model="confirmPassword"
                            required
                            placeholder="Ulangi kata sandi Anda"
                            class="w-full pl-10 pr-11 py-2.5 bg-slate-50 border border-slate-200 focus:ring-[#2563EB]/25 focus:border-[#2563EB] rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 transition duration-200"
                        >
                        {{-- Toggle Confirm Password Visibility --}}
                        <button
                            type="button"
                            @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                            title="Tampilkan / Sembunyikan Konfirmasi Sandi"
                        >
                            <svg x-show="!showConfirmPassword" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showConfirmPassword" x-cloak class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    <div x-show="confirmPassword.length > 0 && password !== confirmPassword" x-cloak class="mt-1 text-xs text-rose-600">
                        Kata sandi konfirmasi tidak sama.
                    </div>
                </div>

                {{-- Persetujuan Kebijakan Privasi & Ketentuan --}}
                <div class="flex items-start pt-1">
                    <input
                        type="checkbox"
                        id="terms"
                        name="terms"
                        required
                        class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB]/25 cursor-pointer"
                    >
                    <label for="terms" class="ml-2 text-xs text-slate-600 cursor-pointer select-none leading-relaxed">
                        Saya menyetujui <a href="#" class="text-[#2563EB] hover:underline font-medium">Syarat & Ketentuan Layanan</a> serta <a href="#" class="text-[#2563EB] hover:underline font-medium">Kebijakan Privasi</a> FERVENT APPAREL.
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:shadow-[#1B2A4A]/30 hover:-translate-y-0.5 active:translate-y-0 focus:outline-hidden focus:ring-2 focus:ring-[#1B2A4A]/40"
                    >
                        Daftar Sebagai Anggota
                    </button>
                </div>
            </form>

            {{-- Divider --}}
            <div class="my-5 flex items-center">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="mx-3 text-[11px] text-slate-400 font-semibold uppercase tracking-wider">atau daftar dengan</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            {{-- Social Registration Buttons --}}
            <div class="grid grid-cols-2 gap-3">
                <a
                    href="{{ route('auth.google') }}"
                    class="inline-flex items-center justify-center gap-2 py-2.5 px-3 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-200 shadow-xs group"
                    title="Daftar dengan Google"
                >
                    <svg class="w-4 h-4 shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span>Google</span>
                </a>

                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 py-2.5 px-3 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-200 shadow-xs"
                    title="Daftar dengan Facebook"
                >
                    <svg class="w-4 h-4 text-[#1877F2] shrink-0" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <span>Facebook</span>
                </button>
            </div>

            {{-- Footer Note Privasi --}}
            <p class="mt-5 text-center text-[11px] text-slate-400 leading-relaxed">
                Data pribadi Anda dienkripsi dan dijaga kerahasiaannya sesuai standar perlindungan data pribadi konsumen.
            </p>
        </div>

    </div>
</div>
@endsection
