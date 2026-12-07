<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login web.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Tampilkan halaman registrasi web.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses login untuk request Web (Form submit session-based) maupun API (JSON-based).
     */
    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->validated();
        $remember = $request->boolean('remember');
        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        // Perlindungan brute-force: maksimal 5 percobaan per menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $message = "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.";

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $message,
                ], 429);
            }

            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => $message,
            ]);
        }

        $normalizedEmail = strtolower(trim($credentials['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
                ], 401);
            }

            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        // Cek apakah akun dinonaktifkan oleh admin
        if (isset($user->is_active) && ! $user->is_active) {
            $inactiveMsg = 'Akun Anda sedang dinonaktifkan. Silakan hubungi layanan pelanggan.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $inactiveMsg], 403);
            }

            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => $inactiveMsg,
            ]);
        }

        // Reset rate limiter jika login sukses
        RateLimiter::clear($throttleKey);

        // Jika request dari Web browser (Session-based Auth)
        if (! $request->wantsJson()) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.products.index'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }

            return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        // Jika request dari API / Rest Client (Token-based Auth)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'poin_reward' => $user->poin_reward,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 200);
    }

    /**
     * Registrasi pengguna baru (Web & API).
     */
    public function register(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => strip_tags(trim($validated['name'])),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            // Security: Registrasi publik WAJIB selalu menjadi 'pelanggan' (mencegah Privilege Escalation)
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        // Memicu event Registered secara aman agar kegagalan SMTP tidak menggagalkan registrasi & auto-login
        $emailSent = true;
        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            $emailSent = false;
            Log::warning("Gagal mengirim email verifikasi ke {$user->email}: " . $e->getMessage());
        }

        if (! $request->wantsJson()) {
            Auth::login($user);
            $request->session()->regenerate();

            $msg = $emailSent
                ? 'Akun berhasil dibuat! Silakan cek kotak masuk email Anda untuk melakukan verifikasi.'
                : 'Akun berhasil dibuat dan Anda sudah masuk! Pengiriman email verifikasi sedang terkendala, silakan coba kirim ulang nanti.';

            return redirect()->route('verification.notice')->with('success', $msg);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'poin_reward' => $user->poin_reward,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 201);
    }

    /**
     * Tampilkan pemberitahuan verifikasi email.
     */
    public function showVerificationNotice(Request $request): View|RedirectResponse
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('home')
            : view('auth.verify-email');
    }

    /**
     * Tangani link verifikasi email yang diklik pengguna dari kotak masuk.
     */
    public function verifyEmail(Request $request, $id, $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Verifikasi kesesuaian hash sha1 dari email pengguna
        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Tautan verifikasi tidak sah.');
        }

        // Security (Anti Ban Bypass): Tolak akses & jangan login otomatis jika akun berstatus suspended
        if (isset($user->is_active) && ! $user->is_active) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan (suspended). Silakan hubungi layanan pelanggan.',
            ]);
        }

        // Tandai email terverifikasi jika belum
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new \Illuminate\Auth\Events\Verified($user));
        }

        // Login otomatis pengguna di perangkat/browser yang membuka link
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Selamat, email Anda berhasil diverifikasi! Akun Anda kini aktif sepenuhnya.');
    }

    /**
     * Kirim ulang link verifikasi email.
     */
    public function resendVerificationEmail(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'info',
                    'message' => 'Email sudah terverifikasi sebelumnya.',
                ], 200);
            }

            return redirect()->route('home');
        }

        $request->user()->sendEmailVerificationNotification();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Tautan verifikasi email baru telah dikirimkan.',
            ], 200);
        }

        return back()->with('status', 'verification-link-sent');
    }

    /**
     * Logout pengguna (Web & API).
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        // 1. Cabut Sanctum Bearer Token terlebih dahulu sebelum logout session
        if ($user && method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
            $token = $user->currentAccessToken();
            if (method_exists($token, 'delete')) {
                $token->delete();
            }
        }

        // 2. Logout Web Session hanya jika request memiliki session aktif (bukan API stateless)
        if ($request->hasSession()) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Logout berhasil. Sesi/Token telah dicabut.',
            ], 200);
        }

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Mendapatkan profil pengguna yang sedang login (API).
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'poin_reward' => $user->poin_reward,
                ],
            ],
        ], 200);
    }
}
