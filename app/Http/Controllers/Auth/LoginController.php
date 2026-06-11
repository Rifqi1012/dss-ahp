<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = \Illuminate\Support\Str::lower($request->input('email')) . '|' . $request->ip();

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials)) {
            \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);
            
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'super_admin') {
                return redirect()->intended('/super-admin/dashboard');
            } elseif ($user->role === 'direktur') {
                return redirect()->intended('/direktur/dashboard');
            } elseif ($user->role === 'hrd') {
                return redirect()->intended('/hrd/dashboard');
            } elseif ($user->role === 'kepala_cabang') {
                return redirect()->intended('/kepala-cabang/dashboard');
            } elseif ($user->role === 'kepala_divisi') {
                return redirect()->intended('/kepala-divisi/dashboard');
            } elseif ($user->role === 'karyawan') {
                return redirect()->intended(route('assessment.my-results'));
            }

            return redirect()->intended('/dashboard');
        }

        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 60); // lock 1 minute

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
