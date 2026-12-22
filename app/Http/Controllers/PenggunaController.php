<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

// Pengelolaan akun pengguna (khusus admin)
class PenggunaController extends Controller
{
    private array $peran = ['admin', 'ukur', 'arsip', 'pimpinan'];

    public function index()
    {
        $daftar = User::orderBy('name')->get();

        // Tandai akun yang masih memakai kata sandi bawaan seeder, supaya admin segera mengganti
        $daftar->each(fn ($u) => $u->sandi_bawaan = Hash::check('password123', $u->password));

        return view('pengguna.index', ['daftar' => $daftar]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:100',
            'username' => ['required', 'alpha_dash:ascii', 'min:3', 'max:30', 'unique:users,username'],
            'role' => ['required', Rule::in($this->peran)],
            'password' => 'required|string|min:8|confirmed',
        ], $this->pesan());

        if ($validator->fails()) {
            return back()->withErrors($validator, 'tambah')->withInput();
        }

        $username = strtolower($request->username);

        (new User())->forceFill([
            'name' => $request->nama,
            'username' => $username,
            'email' => $username . '@simongu.test', // kolom email wajib ada di tabel users
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'aktif' => true,
        ])->save();

        return back()->with('ok', 'Akun ' . $username . ' berhasil ditambahkan.');
    }

    public function update(Request $request, User $pengguna)
    {
        $diri = $pengguna->id === auth()->id();

        $aturan = [
            'nama' => 'required|string|max:100',
            'username' => ['required', 'alpha_dash:ascii', 'min:3', 'max:30',
                           Rule::unique('users', 'username')->ignore($pengguna->id)],
        ];
        // Peran akun sendiri tidak boleh diubah supaya admin tidak mengunci dirinya sendiri
        if (! $diri) {
            $aturan['role'] = ['required', Rule::in($this->peran)];
        }

        $validator = Validator::make($request->all(), $aturan, $this->pesan());

        if ($validator->fails()) {
            return back()->withErrors($validator, 'ubah')->withInput()
                ->with('pengguna_aksi', route('pengguna.update', $pengguna))
                ->with('pengguna_diri', $diri);
        }

        $username = strtolower($request->username);
        $data = ['name' => $request->nama, 'username' => $username, 'email' => $username . '@simongu.test'];
        if (! $diri) {
            $data['role'] = $request->role;
        }

        $pengguna->forceFill($data)->save();

        return back()->with('ok', 'Akun ' . $username . ' berhasil diubah.');
    }

    public function ubahAktif(Request $request, User $pengguna)
    {
        $request->validate(['aktif' => 'required|in:0,1']);

        if ($pengguna->id === auth()->id()) {
            return back()->withErrors(['aktif' => 'Akun Anda sendiri tidak dapat dinonaktifkan.']);
        }

        $aktif = (bool) $request->aktif;
        $pengguna->forceFill(['aktif' => $aktif])->save();

        return back()->with('ok', 'Akun ' . $pengguna->username . ($aktif ? ' diaktifkan kembali.' : ' dinonaktifkan.'));
    }

    public function resetSandi(Request $request, User $pengguna)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed',
        ], $this->pesan());

        if ($validator->fails()) {
            return back()->withErrors($validator, 'sandi')
                ->with('pengguna_aksi', route('pengguna.sandi', $pengguna))
                ->with('pengguna_nama', $pengguna->name);
        }

        $pengguna->forceFill(['password' => Hash::make($request->password)])->save();

        return back()->with('ok', 'Kata sandi akun ' . $pengguna->username . ' berhasil direset.');
    }

    private function pesan(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, garis bawah, dan tanda hubung.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 30 karakter.',
            'username.unique' => 'Username sudah dipakai akun lain.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ];
    }
}