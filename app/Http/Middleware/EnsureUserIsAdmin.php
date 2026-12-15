<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            $message = 'Akses ditolak. Anda tidak memiliki izin untuk mengakses dashboard admin.';

            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $message,
                ], $request->user() ? 403 : 401);
            }

            return redirect()->route('home')->with('error', $message);
        }

        return $next($request);
    }
}

