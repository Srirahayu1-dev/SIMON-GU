@extends('layouts.app')
@section('judul', 'Data GU')
@section('isi')
@php $bisaTambah = in_array(auth()->user()->role, ['admin', 'ukur']); @endphp

<h1 class="h4 mb-3">Data gambar ukur</h1>

<form method="GET" class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-4">
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari no. GU, pemohon, atau no. berkas">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->id }}" @selected(request('status') == $s->id)>{{ $s->nama_status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="kecamatan" class="form-select">
                    <option value="">Semua kecamatan</option>
                    @foreach ($kecamatanList as $k)
                        <option value="{{ $k->id }}" @selected(request('kecamatan') == $k->id)>{{ $k->nama_kecamatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="petugas" class="form-select">
                    <option value="">Semua petugas ukur</option>
                    @foreach ($petugasList as $p)
                        <option value="{{ $p->id }}" @selected(request('petugas') == $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">Tanggal ukur dari</span>
                    <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">sampai</span>
                    <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <button class="btn btn-success">Cari</button>
            <a href="{{ route('gu.index') }}" class="btn btn-outline-secondary">Atur ulang</a>
            @if ($bisaTambah)
                <button type="button" class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah GU</button>
            @endif
        </div>
    </div>
</form>

<p class="text-muted small mb-2">{{ $daftar->total() }} GU ditemukan.</p>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>No. GU</th><th>No. Berkas</th><th>Pemohon</th><th>Desa</th><th>Kecamatan</th><th>Tgl ukur</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($daftar as $g)
        <tr>
            <td>{{ $g->nomor_gu }}</td>
            <td>{{ $g->nomor_berkas }}</td>
            <td>{{ $g->nama_pemohon }}</td>
            <td>{{ $g->desa->nama_desa }}</td>
            <td>{{ $g->desa->kecamatan->nama_kecamatan }}</td>
            <td>{{ $g->tanggal_ukur->format('d-m-Y') }}</td>
            <td><span class="badge text-bg-{{ $g->status->warna }}">{{ $g->status->nama_status }}</span></td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-success" data-detail="{{ route('gu.show', $g) }}">Detail</button>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-muted">Tidak ada data yang cocok.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $daftar->links() }}</div>

@include('gu._pop_detail')

{{-- Pop-up tambah GU --}}
@if ($bisaTambah)
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="{{ route('gu.store') }}" class="modal-content">
                @csrf
                <div class="modal-header form-bagian">
                    <h5 class="modal-title fw-bold">Tambah gambar ukur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body form-bagian">
                    <div class="mb-3">
                        <label class="form-label">Nomor GU</label>
                        <input name="nomor_gu" value="{{ old('nomor_gu') }}" placeholder="131/2026"
                               class="form-control @error('nomor_gu') is-invalid @enderror">
                        @error('nomor_gu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Format: nomor/tahun, contoh 131/2026.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor berkas</label>
                        <input name="nomor_berkas" value="{{ old('nomor_berkas') }}"
                               class="form-control @error('nomor_berkas') is-invalid @enderror">
                        @error('nomor_berkas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama pemohon</label>
                        <input name="nama_pemohon" value="{{ old('nama_pemohon') }}"
                               class="form-control @error('nama_pemohon') is-invalid @enderror">
                        @error('nama_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3" id="blokDesa">
                        @php $desaLama = old('desa_id') ? $desa->firstWhere('id', old('desa_id')) : null; @endphp
                        <label class="form-label">Desa</label>
                        <input type="hidden" name="desa_id" id="desaId" value="{{ old('desa_id') }}">
                        <input type="text" id="cariDesa" autocomplete="off"
                               placeholder="Ketik nama desa atau kecamatan"
                               value="{{ $desaLama ? $desaLama->nama_desa . ' - Kecamatan ' . $desaLama->kecamatan->nama_kecamatan : '' }}"
                               class="form-control @error('desa_id') is-invalid @enderror">
                        <div id="hasilDesa" class="list-group mt-1 d-none" style="max-height:200px; overflow-y:auto;"></div>
                        <div class="invalid-feedback" id="galatDesa">@error('desa_id'){{ $message }}@else Pilih desa dari daftar hasil pencarian.@enderror</div>
                        <div class="form-text">Ketik nama desa atau nama kecamatan, lalu klik hasil yang muncul.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal ukur</label>
                        <input type="date" name="tanggal_ukur" value="{{ old('tanggal_ukur', now()->toDateString()) }}" min="2000-01-01" max="{{ now()->toDateString() }}"
                               class="form-control @error('tanggal_ukur') is-invalid @enderror">
                        @error('tanggal_ukur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Keterangan (opsional)</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Tulis keterangan tambahan di sini">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer form-bagian">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="tombolTambah" class="btn btn-success px-4">Tambah GU</button>
                </div>

                {{-- Konfirmasi tambah (tersembunyi sampai tombol Tambah GU ditekan) --}}
                <div class="modal-header konfirmasi-bagian d-none">
                    <h5 class="modal-title fw-bold">Tambahkan GU?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body konfirmasi-bagian d-none">
                    <p class="mb-3">Pastikan data berikut sudah benar sebelum GU ditambahkan.</p>
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr><th class="text-muted fw-normal" style="width:38%">Nomor GU</th><td id="rkNomorGu"></td></tr>
                            <tr><th class="text-muted fw-normal">Nomor berkas</th><td id="rkNomorBerkas"></td></tr>
                            <tr><th class="text-muted fw-normal">Nama pemohon</th><td id="rkPemohon"></td></tr>
                            <tr><th class="text-muted fw-normal">Desa</th><td id="rkDesa"></td></tr>
                            <tr><th class="text-muted fw-normal">Tanggal ukur</th><td id="rkTanggal"></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer konfirmasi-bagian d-none">
                    <button type="button" class="btn btn-outline-secondary" data-aksi-tambah="kembali">Tutup</button>
                    <button type="submit" class="btn btn-success px-4">Tambahkan</button>
                </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('script')
@if ($bisaTambah)
<script>
(function () {
    var elTambah = document.getElementById('modalTambah');
    @if (session('tambah') || $errors->hasAny(['nomor_gu', 'nomor_berkas', 'nama_pemohon', 'desa_id', 'tanggal_ukur', 'keterangan']))
    if (elTambah) { new bootstrap.Modal(elTambah).show(); }
    @endif
})();
</script>
<script>
(function () {
    var el = document.getElementById('modalTambah');
    var form = el.querySelector('form');
    var tombol = document.getElementById('tombolTambah');

    function tampilKonfirmasi(ya) {
        el.querySelectorAll('.form-bagian').forEach(function (x) { x.classList.toggle('d-none', ya); });
        el.querySelectorAll('.konfirmasi-bagian').forEach(function (x) { x.classList.toggle('d-none', !ya); });
    }

    function tanggalIndonesia(nilai) {
        var p = nilai.split('-');
        return p.length === 3 ? p[2] + '-' + p[1] + '-' + p[0] : nilai;
    }

    function mintaKonfirmasi() {
        var f = form.elements;
        var wajib = ['nomor_gu', 'nomor_berkas', 'nama_pemohon', 'desa_id', 'tanggal_ukur'];
        var lengkap = wajib.every(function (n) { return f[n] && f[n].value.trim() !== ''; });

        if (!lengkap) {
            // Isian belum lengkap: kirim biasa supaya pesan kesalahan tampil di kolom yang bermasalah
            if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
            return;
        }

        document.getElementById('rkNomorGu').textContent = f.nomor_gu.value.trim();
        document.getElementById('rkNomorBerkas').textContent = f.nomor_berkas.value.trim();
        document.getElementById('rkPemohon').textContent = f.nama_pemohon.value.trim();
        document.getElementById('rkDesa').textContent = document.getElementById('cariDesa').value;
        document.getElementById('rkTanggal').textContent = tanggalIndonesia(f.tanggal_ukur.value);
        tampilKonfirmasi(true);
    }

    tombol.addEventListener('click', mintaKonfirmasi);

    el.querySelectorAll('[data-aksi-tambah="kembali"]').forEach(function (x) {
        x.addEventListener('click', function () { tampilKonfirmasi(false); });
    });

    // Setiap pop-up ditutup, kembali ke tampilan formulir
    el.addEventListener('hidden.bs.modal', function () { tampilKonfirmasi(false); });

    // Enter pada kolom isian ikut meminta konfirmasi (bukan langsung menyimpan)
    form.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.defaultPrevented && e.target.tagName === 'INPUT') {
            e.preventDefault();
            var konfirmasiTampil = !el.querySelector('.konfirmasi-bagian').classList.contains('d-none');
            if (!konfirmasiTampil) { mintaKonfirmasi(); }
        }
    });
})();
</script>
<script>
(function () {
    var input = document.getElementById('cariDesa');
    if (!input) { return; }
    var idDesa = document.getElementById('desaId');
    var hasil = document.getElementById('hasilDesa');
    var semua = @json($desa->map(fn ($d) => ['id' => $d->id, 'desa' => $d->nama_desa, 'kecamatan' => $d->kecamatan->nama_kecamatan])->values());
    var tampil = [];
    var aktif = -1;

    // Cari berdasarkan nama desa dan/atau nama kecamatan (semua kata yang diketik harus cocok)
    function cari(kata) {
        var q = kata.toLowerCase().trim();
        var token = q.split(/\s+/).filter(Boolean);
        var cocok = semua.filter(function (d) {
            var teks = (d.desa + ' kecamatan ' + d.kecamatan).toLowerCase();
            return token.every(function (t) { return teks.indexOf(t) !== -1; });
        });
        function skor(d) {
            var n = d.desa.toLowerCase();
            if (q !== '' && n.indexOf(q) === 0) { return 0; }
            if (q !== '' && n.indexOf(q) !== -1) { return 1; }
            return 2;
        }
        cocok.sort(function (a, b) {
            return skor(a) - skor(b) || a.kecamatan.localeCompare(b.kecamatan) || a.desa.localeCompare(b.desa);
        });
        return cocok.slice(0, 60);
    }

    function tutup() {
        hasil.classList.add('d-none');
        aktif = -1;
    }

    function pilih(d) {
        idDesa.value = d.id;
        input.value = d.desa + ' - Kecamatan ' + d.kecamatan;
        input.classList.remove('is-invalid');
        tutup();
    }

    function gambar() {
        hasil.innerHTML = '';
        if (tampil.length === 0) {
            var kosong = document.createElement('div');
            kosong.className = 'list-group-item text-muted';
            kosong.textContent = 'Desa tidak ditemukan. Coba kata lain.';
            hasil.appendChild(kosong);
        }
        tampil.forEach(function (d, i) {
            var tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'list-group-item list-group-item-action py-2' + (i === aktif ? ' active' : '');
            var nama = document.createElement('span');
            nama.className = 'fw-semibold';
            nama.textContent = d.desa;
            var kec = document.createElement('small');
            kec.className = 'ms-2';
            kec.style.opacity = '.75';
            kec.textContent = 'Kecamatan ' + d.kecamatan;
            tombol.appendChild(nama);
            tombol.appendChild(kec);
            tombol.addEventListener('mousedown', function (e) {
                e.preventDefault();
                pilih(d);
            });
            hasil.appendChild(tombol);
        });
        hasil.classList.remove('d-none');
    }

    function perbarui() {
        tampil = cari(input.value);
        aktif = tampil.length > 0 ? 0 : -1;
        gambar();
    }

    input.addEventListener('input', function () {
        idDesa.value = '';          // pilihan harus dipilih ulang dari daftar
        perbarui();
    });
    input.addEventListener('focus', function () {
        if (idDesa.value === '') { perbarui(); } else { input.select(); }
    });
    input.addEventListener('blur', tutup);
    input.addEventListener('keydown', function (e) {
        if (hasil.classList.contains('d-none')) { return; }
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            aktif = Math.min(aktif + 1, tampil.length - 1);
            gambar();
            if (hasil.children[aktif]) { hasil.children[aktif].scrollIntoView({ block: 'nearest' }); }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            aktif = Math.max(aktif - 1, 0);
            gambar();
            if (hasil.children[aktif]) { hasil.children[aktif].scrollIntoView({ block: 'nearest' }); }
        } else if (e.key === 'Enter') {
            if (aktif >= 0 && tampil[aktif]) {
                e.preventDefault();
                pilih(tampil[aktif]);
            }
        } else if (e.key === 'Escape') {
            e.stopPropagation();    // tutup daftar saja, bukan seluruh pop-up
            tutup();
        }
    });

    // Cegah simpan kalau desa belum dipilih dari daftar
    input.form.addEventListener('submit', function (e) {
        if (idDesa.value === '') {
            e.preventDefault();
            input.classList.add('is-invalid');
            input.focus();
        }
    });
})();
</script>
@endif
@endpush