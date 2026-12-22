@extends('layouts.app')
@section('judul', 'Laporan')
@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <h1 class="h4 mb-1">Laporan data GU</h1>
        <p class="text-muted mb-0">Isi periode dan pilih status GU, lalu ekspor ke berkas CSV atau Excel (XLSX).</p>
    </div>
    <a href="{{ route('laporan.rekap') }}" class="btn btn-outline-dark">Rekap per kecamatan dan bulan</a>
</div>

<form id="formLaporan" method="GET" action="{{ route('laporan.index') }}" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal ukur, dari</label>
                <input type="date" name="dari" value="{{ old('dari', request('dari')) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ old('sampai', request('sampai')) }}" class="form-control">
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label fw-semibold d-block">Status GU</label>
            <div class="mb-2">
                <button type="button" id="pilihSemua" class="btn btn-sm btn-outline-secondary">Pilih semua status</button>
            </div>
            @foreach ($daftarStatus as $s)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="status[]" value="{{ $s->id }}"
                           id="status{{ $s->id }}" @checked(in_array($s->id, (array) old('status', request('status', []))))>
                    <label class="form-check-label" for="status{{ $s->id }}">{{ $s->nama_status }}</label>
                </div>
            @endforeach
        </div>

        <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
            <button type="submit" name="pratinjau" value="1" class="btn btn-outline-dark">Tampilkan pratinjau</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Atur ulang</a>
            <button type="button" id="tombolEkspor" data-bs-toggle="modal" data-bs-target="#modalEkspor" class="btn btn-dark ms-auto">Ekspor laporan (CSV)</button>
        </div>
        <div id="petunjuk" class="form-text text-end">Tombol ekspor aktif setelah tanggal dari dan sampai diisi, dan minimal satu status dipilih.</div>
    </div>
</form>

<h2 class="h6 fw-bold mb-2">Pratinjau isi laporan</h2>
@if ($baris === null)
    <div class="card shadow-sm">
        <div class="card-body text-muted">
            Isi tanggal dari dan sampai, pilih status GU, lalu klik <strong>Tampilkan pratinjau</strong>
            untuk melihat isi laporan yang akan diekspor.
        </div>
    </div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. GU</th>
                        <th>No. Berkas</th>
                        <th>Pemohon</th>
                        <th>Kecamatan</th>
                        <th>Desa</th>
                        <th>Tanggal Ukur</th>
                        <th>Status</th>
                        <th>Lama di Tahap (hari)</th>
                        <th>Lokasi Arsip</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($baris as $g)
                    <tr>
                        <td>{{ $g->nomor_gu }}</td>
                        <td>{{ $g->nomor_berkas }}</td>
                        <td>{{ $g->nama_pemohon }}</td>
                        <td>{{ $g->desa->kecamatan->nama_kecamatan }}</td>
                        <td>{{ $g->desa->nama_desa }}</td>
                        <td>{{ $g->tanggal_ukur->format('d-m-Y') }}</td>
                        <td>{{ $g->status->nama_status }}</td>
                        <td>{{ $g->lama_hari }}</td>
                        <td>{{ $g->arsip?->lokasi_arsip }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-muted">Tidak ada GU yang sesuai dengan pilihan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <p class="text-muted small mb-0">
            Menampilkan {{ $baris->firstItem() ?? 0 }} sampai {{ $baris->lastItem() ?? 0 }} dari {{ $baris->total() }} data.
            File CSV berisi seluruh {{ $baris->total() }} data tersebut.
        </p>
        {{ $baris->links() }}
    </div>
    <p class="text-muted fst-italic small">Berkas hasil ekspor: laporan-gu-{{ now()->format('Ymd') }}.csv</p>
@endif

{{-- Pop-up konfirmasi ekspor --}}
<div class="modal fade" id="modalEkspor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">File akan diekspor?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Laporan akan diunduh dengan pilihan berikut. Pilih <strong>Tutup</strong> kalau tidak jadi atau ingin mengubah pilihan.</p>
                <div class="mb-3">
                    <div class="small text-muted mb-1">Format berkas</div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="format" id="formatCsv" value="csv" form="formLaporan" checked>
                        <label class="form-check-label" for="formatCsv">CSV</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="format" id="formatXlsx" value="xlsx" form="formLaporan">
                        <label class="form-check-label" for="formatXlsx">Excel (XLSX)</label>
                    </div>
                </div>
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><th class="text-muted fw-normal" style="width:32%">Periode</th><td id="rkPeriode"></td></tr>
                        <tr><th class="text-muted fw-normal">Status GU</th><td id="rkStatus"></td></tr>
                        <tr><th class="text-muted fw-normal">Nama berkas</th><td id="rkNamaBerkas">laporan-gu-{{ now()->format('Ymd') }}.csv</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" id="tombolYaEkspor" form="formLaporan" formaction="{{ route('laporan.export') }}" class="btn btn-dark px-4">Ya, ekspor</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var form = document.getElementById('formLaporan');
    var modalEl = document.getElementById('modalEkspor');
    var ya = document.getElementById('tombolYaEkspor');

    function tanggalIndonesia(nilai) {
        var p = nilai.split('-');
        return p.length === 3 ? p[2] + '-' + p[1] + '-' + p[0] : nilai;
    }

    // Isi ringkasan pilihan setiap kali pop-up dibuka
    modalEl.addEventListener('show.bs.modal', function () {
        var kotak = Array.prototype.slice.call(form.querySelectorAll('input[name="status[]"]'));
        var dipilih = kotak.filter(function (c) { return c.checked; });
        var nama = dipilih.map(function (c) {
            return document.querySelector('label[for="' + c.id + '"]').textContent.trim();
        });

        document.getElementById('rkPeriode').textContent =
            tanggalIndonesia(form.querySelector('[name="dari"]').value) + ' sampai ' +
            tanggalIndonesia(form.querySelector('[name="sampai"]').value);
        document.getElementById('rkStatus').textContent =
            (kotak.length > 0 && dipilih.length === kotak.length)
                ? 'Semua status (' + kotak.length + ')'
                : nama.join(', ');
    });

    // Nama berkas mengikuti format yang dipilih
    var tanggalBerkas = @json(now()->format('Ymd'));
    function perbaruiNamaBerkas() {
        var xlsx = document.getElementById('formatXlsx').checked;
        document.getElementById('rkNamaBerkas').textContent = 'laporan-gu-' + tanggalBerkas + (xlsx ? '.xlsx' : '.csv');
    }
    modalEl.addEventListener('show.bs.modal', perbaruiNamaBerkas);
    document.getElementById('formatCsv').addEventListener('change', perbaruiNamaBerkas);
    document.getElementById('formatXlsx').addEventListener('change', perbaruiNamaBerkas);

    // Setelah "Ya, ekspor" ditekan, unduhan dimulai lalu pop-up ditutup
    ya.addEventListener('click', function () {
        setTimeout(function () { bootstrap.Modal.getOrCreateInstance(modalEl).hide(); }, 300);
    });
})();
</script>
<script>
(function () {
    var form   = document.getElementById('formLaporan');
    var dari   = form.querySelector('[name="dari"]');
    var sampai = form.querySelector('[name="sampai"]');
    var status = Array.prototype.slice.call(form.querySelectorAll('input[name="status[]"]'));
    var semua  = document.getElementById('pilihSemua');
    var tombol = document.getElementById('tombolEkspor');
    var info   = document.getElementById('petunjuk');

    function periksa() {
        var adaStatus = status.some(function (c) { return c.checked; });
        var kurang = [];
        if (dari.value === '')   { kurang.push('isi tanggal dari'); }
        if (sampai.value === '') { kurang.push('isi tanggal sampai'); }
        if (dari.value !== '' && sampai.value !== '' && dari.value > sampai.value) {
            kurang.push('tanggal sampai tidak boleh lebih awal dari tanggal dari');
        }
        if (!adaStatus) { kurang.push('pilih minimal satu status'); }

        tombol.disabled = kurang.length > 0;
        semua.textContent = (status.length > 0 && status.every(function (c) { return c.checked; }))
            ? 'Batalkan semua pilihan' : 'Pilih semua status';
        info.textContent = kurang.length > 0
            ? 'Tombol ekspor aktif setelah: ' + kurang.join(', ') + '.'
            : 'Siap diekspor.';
    }

    semua.addEventListener('click', function () {
        var sudahSemua = status.every(function (c) { return c.checked; });
        status.forEach(function (c) { c.checked = !sudahSemua; });
        periksa();
    });
    form.addEventListener('input', periksa);
    form.addEventListener('change', periksa);
    periksa();
})();
</script>
@endsection