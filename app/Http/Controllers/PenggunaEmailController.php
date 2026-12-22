<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Admin menambah atau mengubah email akun. Email dipakai untuk mengirim tautan reset kata sandi
 * (fitur lupa kata sandi lewat email hanya berlaku untuk akun Admin).
 */
class PenggunaEmailController extends Controller
{
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'email.required' => 'Isi alamat email dulu ya.',
            'email.email' => 'Format email belum benar. Contoh: nama@instansi.go.id',
            'email.max' => 'Email terlalu panjang (maksimal 150 karakter).',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ]);

        if ($validator->fails()) {
            // Pop-up dibuka kembali dengan pesan kesalahan
            return redirect()->route('pengguna.index')
                ->withErrors($validator, 'email')
                ->withInput()
                ->with('email_aksi', route('pengguna.email', $user))
                ->with('email_nama', $user->name);
        }

        $user->forceFill(['email' => strtolower(trim($request->input('email')))])->save();

        return redirect()->route('pengguna.index')
            ->with('ok', 'Email untuk ' . $user->name . ' sudah disimpan.');
    }
}