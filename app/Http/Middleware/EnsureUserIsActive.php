<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Memastikan pengguna yang sedang terautentikasi berstatus aktif (is_active = true).
     * Jika akun telah di-suspend oleh Admin, langsung cabut token/sesi dan tolak akses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && isset($user->is_active) && ! $user->is_active) {
            // Cabut Sanctum token jika ada
            if (method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
                $token = $user->currentAccessToken();
                if (method_exists($token, 'delete')) {
                    $token->delete();
                }
            }

            // Cabut Web session jika ada
            if ($request->hasSession()) {
                if (Auth::guard('web')->check()) {
                    Auth::guard('web')->logout();
                }
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            $message = 'Akun Anda telah dinonaktifkan (suspended). Silakan hubungi layanan pelanggan.';

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $message,
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => $message,
            ]);
        }

        return $next($request);
    }
}

