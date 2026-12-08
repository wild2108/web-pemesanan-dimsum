<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'role' => 'required|in:admin,director',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Cek apakah role akun sesuai dengan pilihan login
            if ($user->role !== $request->role) {
                Auth::logout();

                return back()
                    ->with('error', 'Role akun tidak sesuai dengan pilihan login.')
                    ->withInput($request->only('email', 'role'));
            }

            // Pastikan hanya admin dan direktur yang dapat login
            if (!in_array($user->role, ['admin', 'director'])) {
                Auth::logout();

                return back()
                    ->with('error', 'Akun tidak memiliki akses.')
                    ->withInput($request->only('email', 'role'));
            }

            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'director') {
                return redirect()->route('director.dashboard');
            }
        }

        return back()
            ->with('error', 'Email atau password salah.')
            ->withInput($request->only('email', 'role'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout.');
    }
}