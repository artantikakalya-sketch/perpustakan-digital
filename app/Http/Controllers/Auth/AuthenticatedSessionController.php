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
     * TAMPILKAN HALAMAN LOGIN
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * PROSES LOGIN
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // cek email & password
        $request->authenticate();

        // regenerate session
        $request->session()->regenerate();

        $user = Auth::user();

        // =====================
        // REDIRECT BERDASARKAN ROLE
        // =====================

        // ADMIN
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // PETUGAS
        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        
        // PEMINJAM
        if($user->role === 'peminjam') {
            return redirect()->route('user.dashboard');
        }

        // selain itu logout
        Auth::logout();

        return redirect()->route('login')->withErrors([
            'email' => 'Akun tidak memiliki akses.',
        ]);
    }

    /**
     * LOGOUT
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
