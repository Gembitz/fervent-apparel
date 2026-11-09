@extends('layout.app')

@section('title', 'Masuk — FERVENT APPAREL')

@section('content')
<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8 bg-[#FBFBFB]">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col lg:flex-row border border-slate-200/70">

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
                <a href="{{ url('/') }}" class="inline-block group mb-10 text-center">
                    <h2 class="text-3xl font-extrabold tracking-[0.3em] text-white uppercase group-hover:text-blue-200 transition">
                        FERVENT
                    </h2>
                    <span class="block text-[10px] tracking-[0.5em] text-white/50 uppercase mt-1 font-semibold group-hover:text-white/70 transition">
                        APPAREL
                    </span>
                </a>

                {{-- Fashion Icon --}}
                <div class="mb-8 flex items-center justify-center">
                    <div class="w-24 h-24 rounded-full border-2 border-white/20 flex items-center justify-center backdrop-blur-xs bg-white/5 shadow-inner">
                        <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>

                {{-- Tagline --}}
                <blockquote class="text-lg font-serif italic text-white/75 leading-relaxed max-w-xs mx-auto">
                    "Style is a way to say who you are without having to speak."
                </blockquote>
                <p class="mt-3 text-xs text-white/40 tracking-widest uppercase font-sans">
                    — Rachel Zoe
                </p>

                {{-- Dots Decoration --}}
                <div class="mt-10 flex items-center justify-center gap-2">
                    <span class="w-2 h-2 bg-white/40 rounded-full"></span>
                    <span class="w-8 h-2 bg-[#2563EB]/70 rounded-full"></span>
                    <span class="w-2 h-2 bg-white/40 rounded-full"></span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="w-full lg:w-1/2 p-6 sm:p-10 lg:p-12 flex flex-col justify-center bg-white"
             x-data="{
                 email: '',
                 password: '',
                 remember: false,
                 showPassword: false,
                 errorMessage: '',
                 emailError: false,
                 passwordError: false,
                 isLoading: false,
                 isSuccess: false,

                 handleLogin() {
                     this.errorMessage = '';
                     this.emailError = false;
                     this.passwordError = false;

                     const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                     const cleanEmail = this.email.trim();

                     // 1. Validasi Alamat Email
                     if (!cleanEmail) {
                         this.errorMessage = 'Alamat email wajib diisi.';
                         this.emailError = true;
                         return;
                     }
                     if (!emailRegex.test(cleanEmail)) {
                         this.errorMessage = 'Format alamat email tidak valid (contoh: nama@email.com).';
                         this.emailError = true;
                         return;
                     }

                     // 2. Validasi Kata Sandi
                     if (!this.password) {
                         this.errorMessage = 'Kata sandi wajib diisi.';
                         this.passwordError = true;
                         return;
                     }
                     if (this.password.length < 8) {
                         this.errorMessage = 'Kata sandi minimal harus terdiri dari 8 karakter.';
                         this.passwordError = true;
                         return;
                     }

                     // 3. Verifikasi Akun dari Local Storage (Frontend Mockup)
                     this.isLoading = true;
                     setTimeout(() => {
                         this.isLoading = false;

                         // Ambil daftar akun terdaftar dari localStorage
                         let users = [];
                         try {
                             users = JSON.parse(localStorage.getItem('fervent_users') || '[]');
                         } catch (e) {
                             users = [];
                         }

                         // Cari akun berdasarkan email (case-insensitive)
                         let matchedUser = users.find(u => u.email && u.email.toLowerCase() === cleanEmail.toLowerCase());

                         // Akun bawaan (fallback untuk pengujian)
                         if (!matchedUser && cleanEmail.toLowerCase() === 'user@fervent.com') {
                             matchedUser = { email: 'user@fervent.com', password: 'password123', fullName: 'Demo Member' };
                         }

                         if (!matchedUser) {
                             // Peringatan jika email belum terdaftar
                             this.errorMessage = 'Alamat email tidak ditemukan atau belum terdaftar.';
                             this.emailError = true;
                             return;
                         }

                         if (matchedUser.password !== this.password) {
                             // Peringatan jika kata sandi salah
                             this.errorMessage = 'Kata sandi yang Anda masukkan salah. Silakan periksa kembali atau gunakan fitur Lupa Kata Sandi.';
                             this.passwordError = true;
                             return;
                         }

                         // Simpan sesi login aktif di browser
                         try {
                             localStorage.setItem('fervent_current_user', JSON.stringify({
                                 email: matchedUser.email,
                                 fullName: matchedUser.fullName || 'Member FERVENT',
                                 loggedInAt: new Date().toISOString()
                             }));
                         } catch (e) {}

                         // Berhasil Masuk
                         this.isSuccess = true;
                         setTimeout(() => {
                             window.location.href = '{{ route('profile') }}';
                         }, 1500);
                     }, 600);
                 }
             }">

            {{-- Mobile Brand Header --}}
            <div class="lg:hidden text-center mb-6">
                <a href="{{ url('/') }}" class="inline-block">
                    <h2 class="text-2xl font-extrabold tracking-[0.25em] text-[#1B2A4A] uppercase">FERVENT</h2>
                    <span class="block text-[9px] tracking-[0.45em] text-slate-400 uppercase -mt-0.5 font-semibold">APPAREL</span>
                </a>
            </div>

            {{-- State: Berhasil Masuk (Simulasi) --}}
            <div x-show="isSuccess" x-cloak class="text-center py-8">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm animate-bounce">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-[#1B2A4A] tracking-tight">Berhasil Masuk!</h2>
                <p class="text-sm text-slate-500 mt-2">Selamat datang kembali di FERVENT APPAREL.</p>
                <p class="text-xs text-blue-600 font-semibold mt-4">Mengalihkan ke profil Anda...</p>
            </div>

            {{-- State: Form Login Normal --}}
            <div x-show="!isSuccess">
                {{-- Heading --}}
                <div class="mb-6">
                    <h1 class="text-2xl lg:text-3xl font-bold text-[#1B2A4A] tracking-tight">
                        Masuk ke Akun Anda
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-[#2563EB] hover:text-[#1D4ED8] font-semibold transition underline decoration-[#2563EB]/30 hover:decoration-[#2563EB]">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>

                {{-- Box Peringatan Error (Jika Salah Password / Salah Format Email) --}}
                <div
                    x-show="errorMessage"
                    x-cloak
                    class="mb-4 p-3.5 bg-red-50 border border-red-200/90 text-red-700 text-xs rounded-xl flex items-start gap-2.5 shadow-xs"
                >
                    <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <strong class="font-bold block">Peringatan:</strong>
                        <span x-text="errorMessage"></span>
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Form Login --}}
                <form @submit.prevent="handleLogin" class="space-y-4">
                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 shrink-0 transition" :class="emailError ? 'text-red-400' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input
                                type="text"
                                id="email"
                                x-model="email"
                                @input="emailError = false; errorMessage = ''"
                                placeholder="nama@email.com"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl text-sm placeholder-slate-400 focus:outline-hidden transition duration-200 border"
                                :class="emailError
                                    ? 'bg-red-50/50 border-red-300 text-red-900 focus:ring-2 focus:ring-red-400/25 focus:border-red-500'
                                    : 'bg-slate-50 border-slate-200 text-slate-800 focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB]'"
                            >
                        </div>
                        <p x-show="emailError" x-cloak class="mt-1.5 text-xs text-red-600 font-medium flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span x-text="errorMessage"></span>
                        </p>
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">
                                Kata Sandi
                            </label>
                            <a href="{{ route('forgot-password') }}" class="text-xs text-[#2563EB] hover:text-[#1D4ED8] font-medium transition">
                                Lupa Kata Sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 shrink-0 transition" :class="passwordError ? 'text-red-400' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                x-model="password"
                                @input="passwordError = false; errorMessage = ''"
                                placeholder="Masukkan kata sandi"
                                class="w-full pl-10 pr-11 py-2.5 rounded-xl text-sm placeholder-slate-400 focus:outline-hidden transition duration-200 border"
                                :class="passwordError
                                    ? 'bg-red-50/50 border-red-300 text-red-900 focus:ring-2 focus:ring-red-400/25 focus:border-red-500'
                                    : 'bg-slate-50 border-slate-200 text-slate-800 focus:ring-2 focus:ring-[#2563EB]/25 focus:border-[#2563EB]'"
                            >
                            {{-- Toggle Password Visibility --}}
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                                title="Tampilkan / Sembunyikan Sandi"
                            >
                                <svg x-show="!showPassword" class="w-4 h-4 shrink-0" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4 shrink-0" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <p x-show="passwordError" x-cloak class="mt-1.5 text-xs text-red-600 font-medium flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span x-text="errorMessage"></span>
                        </p>
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center pt-1">
                        <input
                            type="checkbox"
                            id="remember"
                            x-model="remember"
                            class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB]/25 cursor-pointer"
                        >
                        <label for="remember" class="ml-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-semibold py-3 rounded-xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md shadow-[#1B2A4A]/20 hover:shadow-lg hover:shadow-[#1B2A4A]/30 hover:-translate-y-0.5 active:translate-y-0 focus:outline-hidden focus:ring-2 focus:ring-[#1B2A4A]/40 flex items-center justify-center gap-2"
                        >
                            <span x-show="!isLoading">Masuk</span>
                            <span x-show="isLoading" x-cloak class="flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                Memverifikasi...
                            </span>
                        </button>
                    </div>
                </form>

                {{-- Divider --}}
                <div class="my-6 flex items-center">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="mx-3 text-[11px] text-slate-400 font-semibold uppercase tracking-wider">atau masuk dengan</span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>

                {{-- Social Login Buttons --}}
                <div class="grid grid-cols-2 gap-3">
                    {{-- Google Button --}}
                    <button
                        type="button"
                        class="inline-flex items-center justify-center gap-2 py-2.5 px-3 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-200 shadow-xs group"
                        title="Masuk dengan Google"
                    >
                        <svg class="w-4 h-4 shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        <span>Google</span>
                    </button>

                    {{-- Facebook Button --}}
                    <button
                        type="button"
                        class="inline-flex items-center justify-center gap-2 py-2.5 px-3 bg-white border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-200 shadow-xs group"
                        title="Masuk dengan Facebook"
                    >
                        <svg class="w-4 h-4 text-[#1877F2] shrink-0" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span>Facebook</span>
                    </button>
                </div>
            </div>

            {{-- Footer Note --}}
            <p class="mt-6 text-center text-[11px] text-slate-400 leading-relaxed">
                Dengan masuk, Anda menyetujui
                <a href="#" class="text-slate-600 hover:text-[#1B2A4A] underline decoration-slate-300 hover:decoration-slate-600 transition">Syarat & Ketentuan</a>
                serta
                <a href="#" class="text-slate-600 hover:text-[#1B2A4A] underline decoration-slate-300 hover:decoration-slate-600 transition">Kebijakan Privasi</a>
                FERVENT APPAREL.
            </p>
        </div>

    </div>
</div>
@endsection
