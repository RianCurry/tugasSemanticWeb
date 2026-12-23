<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $login = (string) $request->input('email');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $credentials = [$field => $login, 'password' => (string) $request->input('password')];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email/username atau kata sandi tidak cocok.',
            ]);
        }

        $user = $request->user();
        if ($user && ! $user->isActiveAccount()) {
            Auth::guard('web')->logout();
            $status = $user->account_status ?? 'pending';
            $message = match ($status) {
                'pending' => 'Akun Anda masih menunggu verifikasi administrator.',
                'rejected' => 'Pendaftaran akun Anda ditolak. Hubungi administrator instansi.',
                'suspended' => 'Akun Anda sedang dinonaktifkan.',
                default => 'Akun Anda belum aktif.',
            };

            throw ValidationException::withMessages(['email' => $message]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }
}
