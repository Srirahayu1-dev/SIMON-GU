@extends('layouts.app')
@section('judul', 'Pengguna')
@section('isi')
@php
    $namaPeran = ['admin' => 'Admin', 'ukur' => 'Petugas Ukur', 'arsip' => 'Petugas Arsip', 'pimpinan' => 'Pimpinan'];
    $galatTambah = $errors->hasBag('tambah');
    $galatUbah = $errors->hasBag('ubah');
    $galatSandi = $errors->hasBag('sandi');
    $galatEmail = $errors->hasBag('email');
    // Email contoh bawaan seeder (@simongu.test) dianggap belum diisi
    $emailBelum = fn ($e) => blank($e) || \Illuminate\Support\Str::endsWith($e, '@simongu.test');
    $emailSaya = auth()->user()->email;
@endphp

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 mb-1">Pengguna</h1>
        <p class="text-muted mb-0">Kelola akun yang dapat masuk ke SIMON-GU.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">Tambah pengguna</button>
</div>

@if ($emailBelum($emailSaya))
    <div class="alert alert-warning d-flex justify-content-between align-items-center gap-3">
        <span>Akun Anda belum memiliki email. Tambahkan email agar kata sandi Admin bisa direset lewat email bila lupa.</span>
        <button type="button" class="btn btn-sm btn-warning text-nowrap" id="bukaEmailDiri">Tambahkan email</button>
    </div>
@endif

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead>
        <tr><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Status</th><th class="text-end">Aksi</th></tr>
    </thead>
    <tbody>
    @foreach ($daftar as $u)
        @php $diri = $u->id === auth()->id(); @endphp
        <tr>
            <td>{{ $u->name }} @if ($diri)<span class="badge text-bg-light border">Anda</span>@endif</td>
            <td>{{ $u->username }}</td>
            <td>
                @if ($emailBelum($u->email))
                    <span class="badge text-bg-warning">Belum diisi</span>
                @else
                    {{ $u->email }}
                @endif
            </td>
            <td>{{ $namaPeran[$u->role] ?? $u->role }}</td>
            <td>
                @if ($u->aktif)
                    <span class="badge text-bg-success">Aktif</span>
                @else
                    <span class="badge text-bg-secondary">Nonaktif</span>
                @endif
                @if ($u->sandi_bawaan)
                    <span class="badge text-bg-warning" title="Masih memakai kata sandi bawaan. Segera reset.">Sandi bawaan</span>
                @endif
            </td>
            <td class="text-end text-nowrap">
                <button type="button" class="btn btn-sm btn-outline-primary btn-ubah"
                        data-aksi="{{ route('pengguna.update', $u) }}" data-nama="{{ $u->name }}"
                        data-username="{{ $u->username }}" data-role="{{ $u->role }}" data-diri="{{ $diri ? 1 : 0 }}">Ubah</button>
                <button type="button" class="btn btn-sm btn-outline-primary btn-email"
                        data-aksi="{{ route('pengguna.email', $u) }}" data-nama="{{ $u->name }}"
                        data-email="{{ $emailBelum($u->email) ? '' : $u->email }}" data-diri="{{ $diri ? 1 : 0 }}">Email</button>
                <button type="button" class="btn btn-sm btn-outline-secondary btn-sandi"
                        data-aksi="{{ route('pengguna.sandi', $u) }}" data-nama="{{ $u->name }}">Reset sandi</button>
                @unless ($diri)
                    <button type="button" class="btn btn-sm {{ $u->aktif ? 'btn-outline-danger' : 'btn-outline-success' }} btn-aktif"
                            data-aksi="{{ route('pengguna.aktif', $u) }}" data-nama="{{ $u->name }}"
                            data-ke="{{ $u->aktif ? 0 : 1 }}">{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                @endunless
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div></div>

{{-- Pop-up tambah pengguna --}}
<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="{{ route('pengguna.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input name="nama" value="{{ $galatTambah ? old('nama') : '' }}"
                           class="form-control @if ($errors->tambah->has('nama')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->tambah->first('nama') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" value="{{ $galatTambah ? old('username') : '' }}" autocomplete="off"
                           class="form-control @if ($errors->tambah->has('username')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->tambah->first('username') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Peran</label>
                    <select name="role" class="form-select @if ($errors->tambah->has('role')) is-invalid @endif">
                        <option value="">Pilih peran</option>
                        @foreach ($namaPeran as $kode => $label)
                            <option value="{{ $kode }}" @selected($galatTambah && old('role') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">{{ $errors->tambah->first('role') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata sandi</label>
                    <input type="password" name="password" autocomplete="new-password"
                           class="form-control @if ($errors->tambah->has('password')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->tambah->first('password') }}</div>
                    <div class="form-text">Minimal 8 karakter.</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Ulangi kata sandi</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success px-4">Tambah pengguna</button>
            </div>
        </form>
    </div>
</div>

{{-- Pop-up ubah pengguna (isinya diisi dari tombol Ubah) --}}
<div class="modal fade" id="modalUbahPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" id="formUbahPengguna" action="{{ session('pengguna_aksi') ?? '#' }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input name="nama" value="{{ $galatUbah ? old('nama') : '' }}"
                           class="form-control @if ($errors->ubah->has('nama')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->ubah->first('nama') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" value="{{ $galatUbah ? old('username') : '' }}" autocomplete="off"
                           class="form-control @if ($errors->ubah->has('username')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->ubah->first('username') }}</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Peran</label>
                    <select name="role" id="ubahRole" class="form-select @if ($errors->ubah->has('role')) is-invalid @endif">
                        @foreach ($namaPeran as $kode => $label)
                            <option value="{{ $kode }}" @selected($galatUbah && old('role') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">{{ $errors->ubah->first('role') }}</div>
                    <div class="form-text d-none" id="ubahInfoDiri">Peran akun Anda sendiri tidak dapat diubah.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary px-4">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Pop-up email akun (untuk tautan reset kata sandi) --}}
<div class="modal fade" id="modalEmailPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" id="formEmailPengguna" action="{{ session('email_aksi') ?? '#' }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Email akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Atur email untuk <strong id="emailNama">{{ session('email_nama') }}</strong>.</p>
                <div class="mb-2">
                    <label class="form-label">Alamat email</label>
                    <input type="email" name="email" autocomplete="off" value="{{ $galatEmail ? old('email') : '' }}"
                           class="form-control @if ($errors->email->has('email')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->email->first('email') }}</div>
                </div>
                <div class="form-text">Dipakai untuk mengirim tautan reset kata sandi. Reset lewat email hanya tersedia untuk akun berperan Admin.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success px-4">Simpan email</button>
            </div>
        </form>
    </div>
</div>

{{-- Pop-up reset kata sandi oleh admin --}}
<div class="modal fade" id="modalSandiPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formSandiPengguna" action="{{ session('pengguna_aksi') ?? '#' }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Reset kata sandi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Atur kata sandi baru untuk <strong id="sandiNama">{{ session('pengguna_nama') }}</strong>.</p>
                <div class="mb-3">
                    <label class="form-label">Kata sandi baru</label>
                    <input type="password" name="password" autocomplete="new-password"
                           class="form-control @if ($errors->sandi->has('password')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->sandi->first('password') }}</div>
                    <div class="form-text">Minimal 8 karakter.</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Ulangi kata sandi baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success px-4">Simpan kata sandi</button>
            </div>
        </form>
    </div>
</div>

{{-- Pop-up konfirmasi nonaktifkan atau aktifkan akun: kecil di tengah layar (class modal-tengah) --}}
<div class="modal fade modal-tengah" id="modalAktifPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formAktifPengguna" action="#" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="aktif" id="aktifNilai" value="0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="aktifJudul">Nonaktifkan akun?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" id="aktifTeks"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger px-4" id="aktifTombol">Ya, nonaktifkan</button>
            </div>
        </form>
    </div>
</div>

@php $diriGalat = (bool) session('pengguna_diri'); @endphp
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    function modal(id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); }

    function bersihkanGalat(form) {
        form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
        form.querySelectorAll('.invalid-feedback').forEach(function (el) { el.textContent = ''; });
    }

    // Ubah
    document.querySelectorAll('.btn-ubah').forEach(function (b) {
        b.addEventListener('click', function () {
            var f = document.getElementById('formUbahPengguna');
            var role = document.getElementById('ubahRole');
            bersihkanGalat(f);
            f.action = b.dataset.aksi;
            f.querySelector('[name="nama"]').value = b.dataset.nama;
            f.querySelector('[name="username"]').value = b.dataset.username;
            role.value = b.dataset.role;
            role.disabled = b.dataset.diri === '1';
            document.getElementById('ubahInfoDiri').classList.toggle('d-none', b.dataset.diri !== '1');
            modal('modalUbahPengguna').show();
        });
    });

    // Email akun
    document.querySelectorAll('.btn-email').forEach(function (b) {
        b.addEventListener('click', function () {
            var f = document.getElementById('formEmailPengguna');
            bersihkanGalat(f);
            f.action = b.dataset.aksi;
            f.querySelector('[name="email"]').value = b.dataset.email;
            document.getElementById('emailNama').textContent = b.dataset.nama;
            modal('modalEmailPengguna').show();
        });
    });
    var bukaDiri = document.getElementById('bukaEmailDiri');
    if (bukaDiri) {
        bukaDiri.addEventListener('click', function () {
            var tombolDiri = document.querySelector('.btn-email[data-diri="1"]');
            if (tombolDiri) { tombolDiri.click(); }
        });
    }

    // Reset kata sandi
    document.querySelectorAll('.btn-sandi').forEach(function (b) {
        b.addEventListener('click', function () {
            var f = document.getElementById('formSandiPengguna');
            bersihkanGalat(f);
            f.reset();
            f.action = b.dataset.aksi;
            document.getElementById('sandiNama').textContent = b.dataset.nama;
            modal('modalSandiPengguna').show();
        });
    });

    // Nonaktifkan atau aktifkan
    document.querySelectorAll('.btn-aktif').forEach(function (b) {
        b.addEventListener('click', function () {
            var aktifkan = b.dataset.ke === '1';
            document.getElementById('formAktifPengguna').action = b.dataset.aksi;
            document.getElementById('aktifNilai').value = b.dataset.ke;
            document.getElementById('aktifJudul').textContent = aktifkan ? 'Aktifkan akun?' : 'Nonaktifkan akun?';
            document.getElementById('aktifTeks').textContent = aktifkan
                ? 'Akun ' + b.dataset.nama + ' dapat masuk kembali ke SIMON-GU.'
                : 'Akun ' + b.dataset.nama + ' tidak dapat masuk ke SIMON-GU sampai diaktifkan kembali.';
            var tombol = document.getElementById('aktifTombol');
            tombol.textContent = aktifkan ? 'Ya, aktifkan' : 'Ya, nonaktifkan';
            tombol.className = 'btn px-4 ' + (aktifkan ? 'btn-success' : 'btn-danger');
            modal('modalAktifPengguna').show();
        });
    });

    // Buka kembali pop-up yang formulirnya ditolak server.
    // Dijalankan setelah halaman selesai dimuat, supaya pengaturan drawer dari layout sudah terpasang.
    document.addEventListener('DOMContentLoaded', function () {
        @if ($galatTambah)
            modal('modalTambahPengguna').show();
        @endif
        @if ($galatUbah)
            document.getElementById('ubahRole').disabled = @json($diriGalat);
            document.getElementById('ubahInfoDiri').classList.toggle('d-none', @json(! $diriGalat));
            modal('modalUbahPengguna').show();
        @endif
        @if ($galatSandi)
            modal('modalSandiPengguna').show();
        @endif
        @if ($galatEmail)
            modal('modalEmailPengguna').show();
        @endif
    });
})();
</script>
@endsection