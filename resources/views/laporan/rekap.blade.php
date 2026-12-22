@extends('layouts.app')
@section('judul', 'Rekap GU')
@section('isi')
<style>
    .cetak-saja { display: none; }
    @media print {
        nav.navbar, .no-print, .alert { display: none !important; }
        .cetak-saja { display: block; }
        body { background: #fff !important; }
        main.container { max-width: 100% !important; padding: 0 !important; }
        .card { border: 0 !important; box-shadow: none !important; }
        table { font-size: 11px; }
    }
</style>

<div class="no-print d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Rekap GU</h1>
        <p class="text-muted mb-0">Jumlah GU per kecamatan dan per bulan, berdasarkan tanggal ukur.</p>
    </div>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Kembali ke Laporan</a>
</div>

<form method="GET" class="no-print card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Tanggal ukur, dari</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>
            <div class="col-md-6 d-flex flex-wrap gap-2">
                <button class="btn btn-success">Tampilkan</button>
                <a href="{{ route('laporan.rekap') }}" class="btn btn-outline-secondary">Atur ulang</a>
                <a href="{{ route('laporan.rekap.excel', request()->query()) }}" class="btn btn-dark ms-md-auto">Unduh Excel</a>
                <button type="button" class="btn btn-outline-dark" onclick="window.print()">Cetak / simpan PDF</button>
            </div>
        </div>
        <div class="form-text mt-2">Untuk PDF: klik Cetak / simpan PDF, lalu pilih "Simpan sebagai PDF" pada pilihan printer.</div>
    </div>
</form>

{{-- Judul yang hanya tampil saat dicetak --}}
<div class="cetak-saja mb-3">
    <h2 class="h5 mb-0">Rekap GU, Kantor Pertanahan Kab. Majalengka</h2>
    <div>Periode tanggal ukur: {{ $periodeTeks }}</div>
    <div>Dicetak: {{ now()->format('d-m-Y H:i') }}</div>
</div>

<h2 class="h6 fw-bold mb-2">Rekap per kecamatan</h2>
<div class="card shadow-sm mb-4"><div class="table-responsive">
<table class="table table-bordered table-sm align-middle mb-0">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Kecamatan</th>
            @foreach ($statuses as $s)
                <th class="text-center">{{ $s->nama_status }}</th>
            @endforeach
            <th class="text-center">Total</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($barisKec as $i => $b)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $b['nama'] }}</td>
            @foreach ($b['per'] as $n)
                <td class="text-center">{{ $n }}</td>
            @endforeach
            <td class="text-center fw-semibold">{{ $b['total'] }}</td>
        </tr>
    @empty
        <tr><td colspan="{{ $statuses->count() + 3 }}" class="text-muted">Belum ada data pada periode ini.</td></tr>
    @endforelse
    </tbody>
    @if (count($barisKec) > 0)
        <tfoot class="table-light fw-semibold">
            <tr>
                <td colspan="2">Jumlah</td>
                @foreach ($totalStatus as $n)
                    <td class="text-center">{{ $n }}</td>
                @endforeach
                <td class="text-center">{{ $totalKec }}</td>
            </tr>
        </tfoot>
    @endif
</table>
</div></div>

<h2 class="h6 fw-bold mb-2">Rekap per bulan</h2>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-bordered table-sm align-middle mb-0">
    <thead class="table-light">
        <tr><th>Bulan</th><th class="text-center">Jumlah GU</th><th class="text-center">Sudah selesai</th><th class="text-center">Belum selesai</th></tr>
    </thead>
    <tbody>
    @forelse ($perBulan as $b)
        <tr>
            <td>{{ $b['label'] }}</td>
            <td class="text-center">{{ $b['total'] }}</td>
            <td class="text-center">{{ $b['selesai'] }}</td>
            <td class="text-center">{{ $b['belum'] }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-muted">Belum ada data pada periode ini.</td></tr>
    @endforelse
    </tbody>
    @if (count($perBulan) > 0)
        <tfoot class="table-light fw-semibold">
            <tr>
                <td>Jumlah</td>
                <td class="text-center">{{ $totalBulan['total'] }}</td>
                <td class="text-center">{{ $totalBulan['selesai'] }}</td>
                <td class="text-center">{{ $totalBulan['belum'] }}</td>
            </tr>
        </tfoot>
    @endif
</table>
</div></div>
<p class="text-muted small mt-2">"Sudah selesai" berarti GU berstatus Selesai, Sudah di-scan, atau Diarsipkan.</p>
@endsection