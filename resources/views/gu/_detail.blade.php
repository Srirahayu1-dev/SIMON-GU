<div class="modal-header align-items-start detail-bagian">
    <div>
        <h5 class="modal-title fw-bold mb-2">GU No. {{ $gu->nomor_gu }}</h5>
        <span class="badge rounded-pill text-bg-{{ $gu->status->warna }}">{{ $gu->status->nama_status }}</span>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
</div>

<div class="modal-body detail-bagian">
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="text-muted small">Pemohon</div>{{ $gu->nama_pemohon }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">No. berkas</div>{{ $gu->nomor_berkas }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">Desa</div>{{ $gu->desa->nama_desa }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">Kecamatan</div>{{ $gu->desa->kecamatan->nama_kecamatan }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">Tanggal ukur</div>{{ $gu->tanggal_ukur->format('d-m-Y') }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">Petugas ukur</div>{{ $gu->petugasUkur->name ?? '-' }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">Lokasi arsip</div>{{ $gu->arsip->lokasi_arsip ?? '-' }}</div>
        <div class="col-6 col-md-3"><div class="text-muted small">Berkas scan</div>
            @if ($gu->arsip && $gu->arsip->file_scan)
                <a href="{{ route('arsip.berkas', $gu) }}" target="_blank" rel="noopener">Lihat PDF</a>
            @else
                -
            @endif
        </div>
    </div>

    {{-- Progres tahapan --}}
    <div class="stepper mb-4">
        @foreach ($semuaStatus as $s)
            @php
                $lewat  = $s->urutan < $gu->status->urutan;
                $skrg   = $s->urutan == $gu->status->urutan;
                $sampai = $s->urutan <= $gu->status->urutan;
            @endphp
            <div class="langkah {{ $lewat ? 'lewat' : '' }} {{ $skrg ? 'sekarang' : '' }} {{ $sampai ? 'sampai' : '' }}">
                <div class="titik">{{ $lewat ? '✓' : '' }}</div>
                <div>{{ $s->nama_status }}</div>
            </div>
        @endforeach
    </div>

    {{-- Ubah status --}}
    @if ($pilihan->isNotEmpty())
        <form method="POST" action="{{ route('gu.status', $gu) }}" class="p-3 rounded-3 mb-4" style="background:#e4ece7">
            @csrf
            <label class="form-label small text-muted mb-1">Ubah status ke</label>
            <select name="status_id" class="form-select mb-3">
                @foreach ($pilihan as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_status }}</option>
                @endforeach
            </select>
            <label class="form-label small text-muted mb-1">Catatan</label>
            <textarea name="catatan" rows="2" class="form-control mb-3" placeholder="Opsional"></textarea>
            <button class="btn btn-success w-100">Simpan status</button>
        </form>
    @endif

    {{-- Riwayat perubahan --}}
    <h6 class="fw-bold mb-3">Riwayat perubahan</h6>
    @forelse ($gu->riwayat as $r)
        <div class="riwayat-item">
            <div class="fw-semibold">{{ $r->statusLama->nama_status ?? 'Baru' }} &rarr; {{ $r->statusBaru->nama_status }}</div>
            <div class="small text-muted">
                {{ $r->waktu_perubahan->format('d-m-Y H:i') }} &middot; oleh {{ $r->user->name ?? '-' }}
                @if ($r->catatan) &middot; {{ $r->catatan }} @endif
            </div>
        </div>
    @empty
        <div class="text-muted">Belum ada riwayat.</div>
    @endforelse
</div>

@php
    $peran = auth()->user()->role;
    $bisaUbah = in_array($peran, ['admin', 'ukur']);
    $bisaHapus = in_array($peran, ['admin', 'ukur', 'arsip']);
@endphp

@if ($bisaHapus)
    {{-- Bagian bawah detail: tombol Ubah data dan Hapus GU --}}
    <div class="modal-footer justify-content-between detail-bagian">
        <div class="d-flex gap-2">
            @if ($bisaUbah)
                <button type="button" class="btn btn-outline-primary btn-sm" data-aksi="ubah">Ubah data</button>
            @endif
            @if ($peran === 'admin' && $mundurPilihan->isNotEmpty())
                <button type="button" class="btn btn-outline-warning btn-sm" data-aksi="mundur">Mundurkan status</button>
            @endif
            <button type="button" class="btn btn-outline-danger btn-sm" data-aksi="minta-hapus">Hapus GU</button>
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
    </div>

    {{-- Konfirmasi hapus (tersembunyi sampai tombol Hapus GU ditekan) --}}
    <div class="modal-header hapus-bagian d-none">
        <h5 class="modal-title fw-bold text-danger">Hapus GU?</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body hapus-bagian d-none">
        <form id="formHapus" method="POST" action="{{ route('gu.destroy', $gu) }}">
            @csrf
            @method('DELETE')
        </form>
        <p class="mb-2">Anda akan menghapus GU <strong>No. {{ $gu->nomor_gu }}</strong> atas nama <strong>{{ $gu->nama_pemohon }}</strong>.</p>
        <p class="text-muted">GU dipindahkan ke menu GU Terhapus, bukan dihapus permanen, dan hanya admin yang dapat memulihkannya. Nama Anda dan alasan di bawah ini ikut tercatat.</p>
        <label class="form-label">Alasan penghapusan</label>
        <textarea form="formHapus" name="alasan" id="hapusAlasan" rows="3" maxlength="255" class="form-control"
                  placeholder="Contoh: salah ketik nomor GU"></textarea>
        <div class="invalid-feedback" data-galat="alasan"></div>
    </div>
    <div class="modal-footer hapus-bagian d-none">
        <button type="button" class="btn btn-outline-secondary" data-aksi="batal-hapus">Batal</button>
        <button type="submit" form="formHapus" class="btn btn-danger">Hapus</button>
    </div>
@endif

@if ($bisaUbah)
    {{-- Formulir ubah data (tersembunyi sampai tombol Ubah data ditekan).
         Semua kolom memakai atribut form="formUbah" supaya tetap terkirim walau berada di luar tag form. --}}
    <div class="modal-header ubah-bagian d-none">
        <h5 class="modal-title fw-bold">Ubah data GU</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body ubah-bagian d-none">
        <form id="formUbah" method="POST" action="{{ route('gu.update', $gu) }}">
            @csrf
            @method('PUT')
        </form>
        <script type="application/json" id="dataDesaUbah">@json($desaPilihan)</script>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nomor GU</label>
                <input form="formUbah" name="nomor_gu" value="{{ $gu->nomor_gu }}" class="form-control">
                <div class="invalid-feedback" data-galat="nomor_gu"></div>
                <div class="form-text">Format: nomor/tahun, contoh 131/2026.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor berkas</label>
                <input form="formUbah" name="nomor_berkas" value="{{ $gu->nomor_berkas }}" class="form-control">
                <div class="invalid-feedback" data-galat="nomor_berkas"></div>
            </div>
            <div class="col-12">
                <label class="form-label">Nama pemohon</label>
                <input form="formUbah" name="nama_pemohon" value="{{ $gu->nama_pemohon }}" class="form-control">
                <div class="invalid-feedback" data-galat="nama_pemohon"></div>
            </div>
            <div class="col-12">
                <label class="form-label">Desa</label>
                <input type="hidden" form="formUbah" name="desa_id" id="ubahDesaId" value="{{ $gu->desa_id }}">
                <input type="text" form="formUbah" id="ubahCariDesa" class="form-control" autocomplete="off"
                       placeholder="Ketik nama desa atau kecamatan"
                       value="{{ $gu->desa->nama_desa }} (Kec. {{ $gu->desa->kecamatan->nama_kecamatan }})">
                <div class="invalid-feedback" data-galat="desa_id"></div>
                <div id="ubahHasilDesa" class="list-group mt-1 overflow-auto" style="max-height:200px" hidden></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal ukur</label>
                <input type="date" form="formUbah" name="tanggal_ukur" value="{{ $gu->tanggal_ukur->format('Y-m-d') }}"
                       min="2000-01-01" max="{{ now()->toDateString() }}" class="form-control">
                <div class="invalid-feedback" data-galat="tanggal_ukur"></div>
            </div>
            <div class="col-12">
                <label class="form-label">Keterangan (opsional)</label>
                <textarea form="formUbah" name="keterangan" rows="3" class="form-control">{{ $gu->keterangan }}</textarea>
                <div class="invalid-feedback" data-galat="keterangan"></div>
            </div>
        </div>
    </div>
    <div class="modal-footer ubah-bagian d-none">
        <button type="button" class="btn btn-outline-secondary" data-aksi="batal-ubah">Batal</button>
        <button type="submit" form="formUbah" class="btn btn-primary px-4">Simpan perubahan</button>
    </div>
@endif

@if ($peran === 'admin' && $mundurPilihan->isNotEmpty())
    {{-- Formulir mundurkan status (tersembunyi sampai tombol Mundurkan status ditekan) --}}
    <div class="modal-header mundur-bagian d-none">
        <h5 class="modal-title fw-bold">Mundurkan status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body mundur-bagian d-none">
        <form id="formMundur" method="POST" action="{{ route('gu.mundur', $gu) }}">
            @csrf
        </form>
        <p class="mb-3">Status GU <strong>No. {{ $gu->nomor_gu }}</strong> saat ini <strong>{{ $gu->status->nama_status }}</strong>. Koreksi ini dicatat pada riwayat beserta alasannya.</p>

        <label class="form-label">Mundur ke status</label>
        <select form="formMundur" name="status_id" id="mundurStatus" class="form-select mb-3"
                data-urutan-sekarang="{{ $gu->status->urutan }}">
            @foreach ($mundurPilihan as $m)
                <option value="{{ $m->id }}" data-urutan="{{ $m->urutan }}" @selected($loop->last)>{{ $m->nama_status }}</option>
            @endforeach
        </select>

        <div id="mundurPeringatan" class="alert alert-warning py-2 small d-none"></div>

        <label class="form-label">Alasan koreksi</label>
        <textarea form="formMundur" name="alasan" id="mundurAlasan" rows="3" maxlength="200" class="form-control"
                  placeholder="Contoh: status salah pilih, seharusnya masih Penggambaran"></textarea>
        <div class="invalid-feedback" data-galat="alasan_mundur"></div>
    </div>
    <div class="modal-footer mundur-bagian d-none">
        <button type="button" class="btn btn-outline-secondary" data-aksi="batal-mundur">Batal</button>
        <button type="submit" form="formMundur" class="btn btn-warning px-4">Mundurkan status</button>
    </div>
@endif