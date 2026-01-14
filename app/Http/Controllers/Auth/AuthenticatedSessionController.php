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
     * Tampilkan halaman login (default Breeze).
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login dan redirect dinamis sesuai role user.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Proses autentikasi Breeze
        $request->authenticate();

        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        // Ambil user yang sedang login
        $user = $request->user();

        // ✅ Redirect: Admin/Trandis -> dashboard, selain itu -> portal-app
        $redirectTo = $user->hasAnyRole(['Admin', 'Trandis'])
            ? '/dashboard'
            : '/portal-app';

        return redirect()->intended($redirectTo);
    }

    /**
     * Logout (Breeze default).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
