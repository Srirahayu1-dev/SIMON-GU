@extends('layouts.app')
@section('judul', 'GU ' . $gu->nomor_gu)
@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">GU No. {{ $gu->nomor_gu }}
        <span class="badge text-bg-{{ $gu->status->warna }} fs-6">{{ $gu->status->nama_status }}</span>
    </h1>
    <a href="{{ route('gu.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="row g-3">
        <div class="col-md-4"><div class="text-muted small">Pemohon</div>{{ $gu->nama_pemohon }}</div>
        <div class="col-md-4"><div class="text-muted small">No. berkas</div>{{ $gu->nomor_berkas }}</div>
        <div class="col-md-4"><div class="text-muted small">Desa / Kecamatan</div>{{ $gu->desa->nama_desa }} / {{ $gu->desa->kecamatan->nama_kecamatan }}</div>
        <div class="col-md-4"><div class="text-muted small">Tanggal ukur</div>{{ $gu->tanggal_ukur->format('d-m-Y') }}</div>
        <div class="col-md-4"><div class="text-muted small">Petugas ukur</div>{{ $gu->petugasUkur->name ?? '-' }}</div>
        <div class="col-md-4"><div class="text-muted small">Lokasi arsip</div>{{ $gu->arsip->lokasi_arsip ?? '-' }}</div>
    </div>
</div></div>

{{-- Stepper progres --}}
<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="d-flex text-center" style="overflow-x:auto">
        @foreach ($semuaStatus as $s)
            @php $done = $s->urutan < $gu->status->urutan; $now = $s->urutan == $gu->status->urutan; @endphp
            <div class="flex-fill" style="min-width:90px">
                <div class="mx-auto mb-1 rounded-circle d-flex align-items-center justify-content-center text-white"
                     style="width:26px;height:26px;background:{{ $now ? '#d9791f' : ($done ? '#1f6b4f' : '#ced4da') }}">
                    {{ $done ? '✓' : '' }}
                </div>
                <div class="small {{ $now ? 'fw-bold' : 'text-muted' }}">{{ $s->nama_status }}</div>
            </div>
        @endforeach
    </div>
</div></div>

{{-- Form ubah status --}}
@if ($pilihan->isNotEmpty())
<div class="card shadow-sm mb-3"><div class="card-body">
    <h2 class="h6">Ubah status</h2>
    <form method="POST" action="{{ route('gu.status', $gu) }}" class="row g-2">
        @csrf
        <div class="col-md-4">
            <select name="status_id" class="form-select">
                @foreach ($pilihan as $p)<option value="{{ $p->id }}">{{ $p->nama_status }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-6"><input name="catatan" class="form-control" placeholder="Catatan (opsional)"></div>
        <div class="col-md-2"><button class="btn btn-success w-100">Simpan status</button></div>
    </form>
</div></div>
@endif

{{-- Riwayat --}}
<div class="card shadow-sm"><div class="card-body">
    <h2 class="h6">Riwayat perubahan</h2>
    <ul class="list-group list-group-flush">
    @forelse ($gu->riwayat as $r)
        <li class="list-group-item">
            <strong>{{ $r->statusLama->nama_status ?? 'Baru' }} &rarr; {{ $r->statusBaru->nama_status }}</strong>
            <div class="small text-muted">
                {{ $r->waktu_perubahan->format('d-m-Y H:i') }} oleh {{ $r->user->name ?? '-' }}
                @if ($r->catatan) &middot; {{ $r->catatan }} @endif
            </div>
        </li>
    @empty
        <li class="list-group-item text-muted">Belum ada riwayat.</li>
    @endforelse
    </ul>
</div></div>
@endsection