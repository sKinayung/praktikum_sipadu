<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        // Batasi 5 kali percobaan salah per menit (mencegah tebak password)
        $kunci = Str::lower($request->input('email')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);
            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan login. '
                    . "Coba lagi dalam {$detik} detik.",
            ])->onlyInput('email');
        }
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Tolak akun yang dinonaktifkan admin
            if (! Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Silakan hubungi admin.',
                ])->onlyInput('email');
            }
            RateLimiter::clear($kunci);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }
        RateLimiter::hit($kunci, 60);
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }
    public function showRegister()
    {
        return view('auth.register');
    }
    // Registrasi hanya untuk warga. Akun admin/petugas/kepala dibuat oleh admin.
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'nik' => 'required|digits:16|unique:users,nik',
            'email' => 'required|email|max:100|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $data['role'] = 'warga';
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang di SIPADU!');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }
}
