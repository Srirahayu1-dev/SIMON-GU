<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAKS_PERCOBAAN = 5; // salah kata sandi sebanyak ini, login dikunci sementara
    private const KUNCI_DETIK = 120;  // lama pengguna harus menunggu (detik)

    public function form()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $kunci = $this->kunci($request);

        // Pembatasan percobaan login (menahan tebak-tebakan kata sandi)
        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $sisa = RateLimiter::availableIn($kunci);

            // Sisa detik dikirim sebagai data supaya halaman login bisa menghitung mundur secara langsung
            return back()->with('kunci_detik', $sisa)->onlyInput('username');
        }

        if (Auth::attempt($cred)) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        RateLimiter::hit($kunci, self::KUNCI_DETIK);

        return back()->withErrors(['username' => 'Username atau kata sandi salah.'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Kunci pembatas: gabungan username dan alamat IP, supaya satu komputer
    // yang salah-salah tidak mengunci pengguna lain.
    private function kunci(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('username')) . '|' . $request->ip());
    }
}