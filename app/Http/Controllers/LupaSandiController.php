<?php

namespace App\Http\Controllers;

use App\Notifications\ResetSandiAdmin;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Lupa kata sandi lewat email. Hanya untuk akun berperan Admin yang aktif.
 * Petugas dan Pimpinan tetap meminta reset kepada Admin lewat halaman Pengguna.
 */
class LupaSandiController extends Controller
{
    // Halaman: masukkan email Admin
    public function formPermintaan()
    {
        return view('auth.lupa-sandi');
    }

    // Kirim tautan reset ke email Admin
    public function kirimTautan(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Isi alamat email Admin dulu ya.',
            'email.email' => 'Format email belum benar. Contoh: nama@instansi.go.id',
        ]);

        $status = Password::sendResetLink(
            // Hanya akun Admin yang aktif yang boleh memakai fitur ini
            ['email' => strtolower(trim($data['email'])), 'role' => 'admin', 'aktif' => 1],
            function ($user, $token) {
                $user->notify(new ResetSandiAdmin($token));
            }
        );

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()->withErrors([
                'email' => 'Permintaan terlalu sering. Tunggu satu menit lalu coba lagi.',
            ]);
        }

        // Jawaban dibuat sama untuk email terdaftar maupun tidak, supaya alamat Admin tidak bisa ditebak
        return back()->with('terkirim', true);
    }

    // Halaman: buat kata sandi baru dari tautan di email
    public function formReset(Request $request, string $token)
    {
        return view('auth.reset-sandi', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    // Simpan kata sandi baru
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Alamat email tidak terbaca. Buka kembali tautan dari email Anda.',
            'email.email' => 'Alamat email tidak valid.',
            'password.required' => 'Isi kata sandi baru dulu ya.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Pengulangan kata sandi belum sama.',
        ]);

        $status = Password::reset(
            [
                'email' => strtolower(trim($data['email'])),
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $data['token'],
                'role' => 'admin',
                'aktif' => 1,
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ]);
                // Kata sandi sudah dipilih sendiri, bukan lagi sandi bawaan
                if (Schema::hasColumn('users', 'sandi_bawaan')) {
                    $user->forceFill(['sandi_bawaan' => false]);
                }
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('status', 'Kata sandi Admin sudah diganti. Silakan masuk dengan kata sandi baru.');
        }

        return back()->withInput($request->only('email'))->withErrors([
            'email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru dari halaman Lupa kata sandi.',
        ]);
    }
}