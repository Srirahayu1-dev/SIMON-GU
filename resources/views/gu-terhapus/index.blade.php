@extends('layouts.app')
@section('judul', 'GU Terhapus')
@section('isi')
<div class="mb-3">
    <h1 class="h4 mb-1">GU Terhapus</h1>
    <p class="text-muted mb-0">GU yang dihapus tidak hilang dari database. Admin dapat memulihkannya di sini.</p>
</div>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead>
        <tr>
            <th>No. GU</th><th>Pemohon</th><th>Desa</th><th>Status terakhir</th>
            <th>Dihapus oleh</th><th>Waktu hapus</th><th>Alasan</th><th></th>
        </tr>
    </thead>
    <tbody>
    @forelse ($daftar as $g)
        <tr>
            <td>{{ $g->nomor_gu }}</td>
            <td>{{ $g->nama_pemohon }}</td>
            <td>{{ $g->desa->nama_desa }}</td>
            <td><span class="badge text-bg-{{ $g->status->warna }}">{{ $g->status->nama_status }}</span></td>
            <td>{{ $g->penghapus->name ?? '-' }}</td>
            <td class="text-nowrap">{{ $g->deleted_at->format('d-m-Y H:i') }}</td>
            <td>{{ $g->alasan_hapus ?? '-' }}</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-success btn-pulihkan"
                        data-aksi="{{ route('gu-terhapus.pulihkan', $g->id) }}"
                        data-nomor="{{ $g->nomor_gu }}" data-nama="{{ $g->nama_pemohon }}">Pulihkan</button>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-muted">Tidak ada GU yang dihapus.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $daftar->links() }}</div>

{{-- Pop-up konfirmasi pulihkan --}}
<div class="modal fade" id="modalPulihkan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formPulihkan" action="#" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Pulihkan GU?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" id="pulihkanTeks"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success px-4">Ya, pulihkan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    document.querySelectorAll('.btn-pulihkan').forEach(function (b) {
        b.addEventListener('click', function () {
            document.getElementById('formPulihkan').action = b.dataset.aksi;
            document.getElementById('pulihkanTeks').textContent =
                'GU No. ' + b.dataset.nomor + ' atas nama ' + b.dataset.nama +
                ' akan tampil kembali di Data GU beserta riwayat dan data arsipnya.';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPulihkan')).show();
        });
    });
})();
</script>
@endsection