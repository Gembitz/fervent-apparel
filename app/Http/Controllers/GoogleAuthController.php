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

        // Cari pengguna berdasarkan google_id terlebih dahulu
        $user = User::where('google_id', $googleUser->getId())->first();

        if (! $user) {
            // Jika google_id belum ada, cari berdasarkan email
            $user = User::where('email', $email)->first();

            if ($user) {
                // Tautkan akun Google ke user yang sudah ada
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    // Akun Google sudah terverifikasi di Google, jadi tandai email sebagai terverifikasi
                    'email_verified_at' => $user->email_verified_at ?? Carbon::now(),
                ]);
            } else {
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
                ]);
            }
        }

        // Login pengguna dan regenerasi session demi keamanan
        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }
}

