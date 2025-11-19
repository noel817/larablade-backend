<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani proses autentikasi user (login).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Validasi dan autentikasi user
        $request->authenticate();

        // Regenerasi session untuk keamanan (mencegah session fixation)
        $request->session()->regenerate();

        // Redirect ke dashboard atau halaman terakhir yang dituju sebelum login
        return redirect()->intended('/dashboard');
    }

    /**
     * Logout user dan hapus session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Setelah logout, arahkan kembali ke halaman utama (welcome)
        return redirect('/');
    }
}
