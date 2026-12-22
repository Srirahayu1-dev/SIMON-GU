<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AkunController extends Controller
{
    // Ubah kata sandi akun sendiri (semua peran)
    public function ubahSandi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password_lama' => 'required',
            'password' => 'required|string|min:8|confirmed|different:password_lama',
        ], [
            'password_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $validator->after(function ($v) use ($request) {
            if (! $v->errors()->has('password_lama')
                && ! Hash::check($request->password_lama, auth()->user()->password)) {
                $v->errors()->add('password_lama', 'Kata sandi saat ini salah.');
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator, 'sandi_sendiri');
        }

        auth()->user()->forceFill(['password' => Hash::make($request->password)])->save();

        return back()->with('ok', 'Kata sandi berhasil diubah.');
    }
}