@extends('layouts.app')
@section('judul', 'Scan dan arsip')
@section('isi')
@php $bisa = in_array(auth()->user()->role, ['admin', 'arsip']); @endphp
<h1 class="h4 mb-1">Scan dan arsip</h1>
<p class="text-muted">
    GU yang sudah selesai menunggu di-scan dan diarsipkan. Berkas hasil scan berformat PDF, maksimal 10 MB.
    @unless ($bisa) Peran Anda hanya dapat melihat. @endunless
</p>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table align-middle mb-0">
    <thead>
        <tr><th>No. GU</th><th>Pemohon</th><th>Status</th><th>Berkas scan</th><th>Aksi / lokasi arsip</th></tr>
    </thead>
    <tbody>
    @forelse ($daftar as $g)
        <tr>
            <td><a href="#" data-detail="{{ route('gu.show', $g) }}">{{ $g->nomor_gu }}</a></td>
            <td>{{ $g->nama_pemohon }}</td>
            <td><span class="badge text-bg-{{ $g->status->warna }}">{{ $g->status->nama_status }}</span></td>

            {{-- Berkas scan --}}
            <td class="text-nowrap">
                @if ($g->arsip && $g->arsip->file_scan)
                    <a href="{{ route('arsip.berkas', $g) }}" target="_blank" rel="noopener">Lihat PDF</a>
                    @if ($bisa && $g->status->urutan >= 6)
                        <button type="button" class="btn btn-sm btn-link btn-unggah" data-bs-toggle="modal" data-bs-target="#modalUnggah"
                                data-aksi="{{ route('arsip.unggah', $g) }}" data-nomor="{{ $g->nomor_gu }}">Ganti</button>
                    @endif
                @elseif ($bisa && $g->status->urutan >= 6)
                    <button type="button" class="btn btn-sm btn-outline-primary btn-unggah" data-bs-toggle="modal" data-bs-target="#modalUnggah"
                            data-aksi="{{ route('arsip.unggah', $g) }}" data-nomor="{{ $g->nomor_gu }}">Unggah PDF</button>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>

            {{-- Aksi dan lokasi arsip: tombol hanya tampil untuk peran yang berhak --}}
            <td>
                @if ($g->status->urutan == 5)
                    @if ($bisa)
                        <form method="POST" action="{{ route('arsip.scan', $g) }}" enctype="multipart/form-data" class="d-flex gap-2">
                            @csrf
                            <input type="file" name="berkas" accept="application/pdf,.pdf" required class="form-control form-control-sm">
                            <button class="btn btn-sm btn-primary text-nowrap">Tandai sudah di-scan</button>
                        </form>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                @elseif ($g->status->urutan == 6)
                    @if ($bisa)
                        <form method="POST" action="{{ route('arsip.simpan', $g) }}" class="d-flex gap-2">
                            @csrf
                            <input name="lokasi_arsip" class="form-control form-control-sm" placeholder="Lemari / rak">
                            <button class="btn btn-sm btn-success text-nowrap">Simpan arsip</button>
                        </form>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                @else
                    {{ $g->arsip->lokasi_arsip ?? '-' }}
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted">Belum ada GU yang selesai.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>

@if ($bisa)
{{-- Pop-up unggah atau ganti berkas scan --}}
<div class="modal fade" id="modalUnggah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formUnggah" action="#" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Unggah berkas scan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Berkas PDF hasil scan untuk GU <strong id="unggahNomor"></strong>. Berkas lama, kalau ada, akan diganti.</p>
                <input type="file" name="berkas" accept="application/pdf,.pdf" required class="form-control">
                <div class="form-text">Format PDF, maksimal 10 MB.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary px-4">Simpan berkas</button>
            </div>
        </form>
    </div>
</div>
<script>
document.querySelectorAll('.btn-unggah').forEach(function (b) {
    b.addEventListener('click', function () {
        var f = document.getElementById('formUnggah');
        f.reset();
        f.action = b.dataset.aksi;
        document.getElementById('unggahNomor').textContent = b.dataset.nomor;
    });
});
</script>
@endif

@include('gu._pop_detail')
@endsection