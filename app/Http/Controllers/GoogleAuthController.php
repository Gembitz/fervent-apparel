<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Arahkan pengguna ke halaman otentikasi Google.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        if (! class_exists(Socialite::class)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Paket Laravel Socialite belum terpasang di server. Silakan hubungi admin atau jalankan "composer require laravel/socialite".',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback dari Google setelah pengguna memberikan izin.
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        if (! class_exists(Socialite::class)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Paket Laravel Socialite belum terpasang di server.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal masuk dengan akun Google. Silakan coba kembali atau gunakan login biasa.',
            ]);
        }

        $email = strtolower(trim($googleUser->getEmail()));

        // Cari pengguna berdasarkan google_id atau email (case-insensitive)
        $user = User::where('google_id', $googleUser->getId())->first();
        $foundByEmail = false;

        if (! $user) {
            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
            $foundByEmail = (bool) $user;
        }

        // Security (Anti Ban Bypass): Tolak login jika akun sudah di-suspend sebelum update/login
        if ($user && isset($user->is_active) && ! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan (suspended). Silakan hubungi layanan pelanggan.',
            ]);
        }

        if ($user && $foundByEmail) {
            // Tautkan akun Google ke user aktif yang sudah ada
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                // Akun Google sudah terverifikasi di Google, jadi tandai email sebagai terverifikasi
                'email_verified_at' => $user->email_verified_at ?? Carbon::now(),
            ]);
        } elseif (! $user) {
            // Buat user baru dari data Google
            $user = User::create([
                'name' => $googleUser->getName() ?? 'Pelanggan FERVENT',
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => null, // Login murni via OAuth Google
                'email_verified_at' => Carbon::now(), // Otomatis terverifikasi
                'role' => 'pelanggan',
                'poin_reward' => 0,
                'is_active' => true,
            ]);
        }

        // Login pengguna dan regenerasi session demi keamanan
        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }
}

