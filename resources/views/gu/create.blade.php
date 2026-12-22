@extends('layouts.app')
@section('judul', 'Tambah GU')
@section('isi')
<h1 class="h4 mb-3">Tambah gambar ukur</h1>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
<form method="POST" action="{{ route('gu.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nomor GU</label>
        <input name="nomor_gu" value="{{ old('nomor_gu') }}" class="form-control" placeholder="131/2026">
    </div>
    <div class="mb-3">
        <label class="form-label">Nomor berkas</label>
        <input name="nomor_berkas" value="{{ old('nomor_berkas') }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Nama pemohon</label>
        <input name="nama_pemohon" value="{{ old('nama_pemohon') }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Desa</label>
        <select name="desa_id" class="form-select">
            @foreach ($desa as $d)
                <option value="{{ $d->id }}" @selected(old('desa_id') == $d->id)>{{ $d->nama_desa }} - {{ $d->kecamatan->nama_kecamatan }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal ukur</label>
        <input type="date" name="tanggal_ukur" value="{{ old('tanggal_ukur', now()->toDateString()) }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Keterangan (opsional)</label>
        <textarea name="keterangan" rows="2" class="form-control">{{ old('keterangan') }}</textarea>
    </div>
    <button class="btn btn-primary">Simpan GU</button>
    <a href="{{ route('gu.index') }}" class="btn btn-link">Batal</a>
</form>
</div></div>
@endsection