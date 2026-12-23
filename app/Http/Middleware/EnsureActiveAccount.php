<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isActiveAccount()) {
            if ($request->expectsJson()) {
                abort(403, 'Akun belum aktif atau tidak memiliki akses.');
            }

            auth()->guard('web')->logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun belum aktif atau tidak memiliki akses.',
            ]);
        }

        return $next($request);
    }
}
