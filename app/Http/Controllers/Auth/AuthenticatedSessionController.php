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
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();

    // Cek peran pengguna setelah login
    $user = $request->user();

    // Pastikan nama kolom peran Anda benar ('usertype' atau 'role')
    if ($user->usertype === 'admin') {
        // Jika admin, arahkan ke dashboard admin
        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    // Jika user biasa, arahkan ke halaman tracking
    return redirect()->intended(route('tracking', absolute: false));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
