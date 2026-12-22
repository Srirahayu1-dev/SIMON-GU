<style>
    /* Progres tahapan di pop-up detail */
    .stepper { display: flex; overflow-x: auto; padding: .25rem 0 .5rem; }
    .stepper .langkah { flex: 1 0 84px; position: relative; text-align: center; font-size: .8rem; color: #6c757d; }
    .stepper .langkah .titik {
        width: 26px; height: 26px; margin: 0 auto .4rem; border-radius: 50%;
        background: #ced4da; color: #fff; font-size: .8rem;
        display: flex; align-items: center; justify-content: center;
        position: relative; z-index: 1;
    }
    .stepper .langkah:not(:first-child)::before {
        content: ""; position: absolute; top: 12px; right: 50%; width: 100%; height: 3px; background: #ced4da;
    }
    .stepper .langkah.sampai::before { background: #1f6b4f; }
    .stepper .langkah.lewat .titik { background: #1f6b4f; }
    .stepper .langkah.sekarang .titik { background: #d9791f; box-shadow: 0 0 0 4px rgba(217, 121, 31, .2); }
    .stepper .langkah.sekarang { color: #212529; font-weight: 700; }

    /* Riwayat perubahan */
    .riwayat-item { border-left: 3px solid #ced4da; padding: .25rem 0 .25rem .9rem; margin-bottom: .75rem; }
</style>

{{-- Pop-up detail GU. Isinya dimuat saat tombol/tautan dengan atribut data-detail diklik. --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content" id="isiDetail"></div>
    </div>
</div>

@push('script')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@php
    // Kalau perubahan data ditolak server, kesalahan dan isian lama dikirim ke skrip supaya formulir terbuka kembali
    $opsiUbah = $errors->hasBag('ubah') ? ['galat' => $errors->getBag('ubah')->toArray(), 'lama' => old()] : null;
@endphp
<script>
(function () {
    var modalDetail = new bootstrap.Modal(document.getElementById('modalDetail'));
    var isi = document.getElementById('isiDetail');
    var dataDesa = null;

    // Tampilkan satu kelompok bagian di dalam pop-up: detail, hapus, atau ubah
    function tampil(kelompok) {
        ['detail', 'hapus', 'ubah', 'mundur'].forEach(function (k) {
            isi.querySelectorAll('.' + k + '-bagian').forEach(function (el) {
                el.classList.toggle('d-none', k !== kelompok);
            });
        });
    }

    function ambilDesa() {
        if (dataDesa === null) {
            var el = isi.querySelector('#dataDesaUbah');
            dataDesa = el ? JSON.parse(el.textContent) : [];
        }
        return dataDesa;
    }

    function pilihDesa(d) {
        var cari = document.getElementById('ubahCariDesa');
        var hasil = document.getElementById('ubahHasilDesa');
        document.getElementById('ubahDesaId').value = d.id;
        cari.value = d.desa + ' (Kec. ' + d.kec + ')';
        cari.classList.remove('is-invalid');
        hasil.hidden = true;
        hasil.innerHTML = '';
    }

    function tampilHasilDesa(kata) {
        var hasil = document.getElementById('ubahHasilDesa');
        hasil.innerHTML = '';
        if (kata === '') { hasil.hidden = true; return; }

        var cocok = ambilDesa().filter(function (d) {
            return d.desa.toLowerCase().indexOf(kata) !== -1 || d.kec.toLowerCase().indexOf(kata) !== -1;
        });

        if (cocok.length === 0) {
            var kosong = document.createElement('div');
            kosong.className = 'list-group-item text-muted small';
            kosong.textContent = 'Desa atau kecamatan tidak ditemukan.';
            hasil.appendChild(kosong);
        } else {
            cocok.slice(0, 50).forEach(function (d) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
                var nama = document.createElement('span');
                nama.textContent = d.desa;
                var kec = document.createElement('small');
                kec.className = 'text-muted';
                kec.textContent = 'Kec. ' + d.kec;
                b.appendChild(nama);
                b.appendChild(kec);
                b.addEventListener('click', function () { pilihDesa(d); });
                hasil.appendChild(b);
            });
            if (cocok.length > 50) {
                var info = document.createElement('div');
                info.className = 'list-group-item text-muted small';
                info.textContent = 'Menampilkan 50 dari ' + cocok.length + ' hasil. Ketik lebih spesifik.';
                hasil.appendChild(info);
            }
        }
        hasil.hidden = false;
    }

    // Buka formulir ubah dengan isian lama dan pesan kesalahan dari server
    function terapkanUbah(opsi) {
        tampil('ubah');
        var lama = opsi.lama || {};

        ['nomor_gu', 'nomor_berkas', 'nama_pemohon', 'tanggal_ukur', 'keterangan'].forEach(function (n) {
            var el = isi.querySelector('[name="' + n + '"]');
            if (el && lama[n] !== undefined && lama[n] !== null) { el.value = lama[n]; }
        });

        if (lama.desa_id) {
            var d = ambilDesa().filter(function (x) { return String(x.id) === String(lama.desa_id); })[0];
            if (d) { pilihDesa(d); }
        } else {
            document.getElementById('ubahDesaId').value = '';
            document.getElementById('ubahCariDesa').value = '';
        }

        var galat = opsi.galat || {};
        Object.keys(galat).forEach(function (n) {
            var kolom = (n === 'desa_id') ? document.getElementById('ubahCariDesa') : isi.querySelector('[name="' + n + '"]');
            if (kolom) { kolom.classList.add('is-invalid'); }
            var pesan = isi.querySelector('[data-galat="' + n + '"]');
            if (pesan) { pesan.textContent = galat[n][0]; }
        });
    }

    // Peringatan pada formulir mundurkan status, sesuai status tujuan yang dipilih
    function perbaruiPeringatanMundur() {
        var pilih = document.getElementById('mundurStatus');
        var kotak = document.getElementById('mundurPeringatan');
        if (!pilih || !kotak) { return; }

        var sekarang = parseInt(pilih.getAttribute('data-urutan-sekarang'), 10);
        var tujuan = parseInt(pilih.options[pilih.selectedIndex].getAttribute('data-urutan'), 10);
        var pesan = '';

        if (sekarang >= 6 && tujuan < 6) {
            pesan = 'Berkas scan dan lokasi arsip GU ini akan dihapus, karena proses scan diulang dari awal.';
        } else if (sekarang === 7 && tujuan === 6) {
            pesan = 'Lokasi arsip GU ini akan dikosongkan.';
        }

        kotak.textContent = pesan;
        kotak.classList.toggle('d-none', pesan === '');
    }

    function bukaDetail(url, pesan, tipe, opsiUbah) {
        dataDesa = null;
        isi.innerHTML = '<div class="modal-body text-center text-muted py-5">Memuat detail GU...</div>';
        modalDetail.show();

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) {
                if (!r.ok) { throw new Error('gagal'); }
                return r.text();
            })
            .then(function (html) {
                isi.innerHTML = html;
                if (pesan) {
                    var kotak = document.createElement('div');
                    kotak.className = 'alert alert-' + (tipe || 'success') + ' py-2';
                    kotak.textContent = pesan;
                    var badan = isi.querySelector('.modal-body');
                    if (badan) { badan.insertBefore(kotak, badan.firstChild); }
                }
                if (opsiUbah) { terapkanUbah(opsiUbah); }
            })
            .catch(function () {
                isi.innerHTML = '<div class="modal-body text-center text-danger py-5">Detail GU gagal dimuat. Muat ulang halaman lalu coba lagi.</div>';
            });
    }

    // Tombol di dalam pop-up: Hapus GU, Batal, Ubah data
    isi.addEventListener('click', function (e) {
        var tombol = e.target.closest('[data-aksi]');
        if (!tombol) { return; }

        var aksi = tombol.getAttribute('data-aksi');
        if (aksi === 'mundur') { perbaruiPeringatanMundur(); tampil('mundur'); }
        else if (aksi === 'batal-mundur') {
            var alasanMundur = document.getElementById('mundurAlasan');
            if (alasanMundur) { alasanMundur.value = ''; alasanMundur.classList.remove('is-invalid'); }
            tampil('detail');
        }
        else if (aksi === 'minta-hapus') { tampil('hapus'); }
        else if (aksi === 'batal-hapus') {
            var alasan = document.getElementById('hapusAlasan');
            if (alasan) { alasan.value = ''; alasan.classList.remove('is-invalid'); }
            tampil('detail');
        }
        else if (aksi === 'ubah') { tampil('ubah'); }
        else if (aksi === 'batal-ubah') {
            var f = document.getElementById('formUbah');
            if (f) { f.reset(); }
            isi.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
            var hasil = document.getElementById('ubahHasilDesa');
            if (hasil) { hasil.hidden = true; hasil.innerHTML = ''; }
            tampil('detail');
        }
    });

    // Kolom desa pada formulir ubah: ketik untuk mencari
    isi.addEventListener('input', function (e) {
        if (e.target.id === 'hapusAlasan') { e.target.classList.remove('is-invalid'); return; }
        if (e.target.id === 'mundurAlasan') { e.target.classList.remove('is-invalid'); return; }
        if (e.target.id !== 'ubahCariDesa') { return; }
        document.getElementById('ubahDesaId').value = '';
        tampilHasilDesa(e.target.value.trim().toLowerCase());
    });

    isi.addEventListener('change', function (e) {
        if (e.target.id === 'mundurStatus') { perbaruiPeringatanMundur(); }
    });

    isi.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && e.target.id === 'ubahCariDesa') {
            e.preventDefault();
            var pertama = document.querySelector('#ubahHasilDesa button');
            if (pertama) { pertama.click(); }
        }
    });

    // Desa harus dipilih dari daftar hasil pencarian
    isi.addEventListener('submit', function (e) {
        // Mundurkan status: alasan wajib diisi
        if (e.target.id === 'formMundur') {
            var alasanKoreksi = document.getElementById('mundurAlasan');
            if (alasanKoreksi.value.trim().length < 5) {
                e.preventDefault();
                alasanKoreksi.classList.add('is-invalid');
                isi.querySelector('[data-galat="alasan_mundur"]').textContent = 'Alasan koreksi wajib diisi, minimal 5 karakter.';
            }
            return;
        }
        // Hapus GU: alasan wajib diisi
        if (e.target.id === 'formHapus') {
            var alasanHapus = document.getElementById('hapusAlasan');
            if (alasanHapus.value.trim().length < 5) {
                e.preventDefault();
                alasanHapus.classList.add('is-invalid');
                isi.querySelector('[data-galat="alasan"]').textContent = 'Alasan penghapusan wajib diisi, minimal 5 karakter.';
            }
            return;
        }
        if (e.target.id !== 'formUbah') { return; }
        if (document.getElementById('ubahDesaId').value === '') {
            e.preventDefault();
            var cari = document.getElementById('ubahCariDesa');
            cari.classList.add('is-invalid');
            isi.querySelector('[data-galat="desa_id"]').textContent = 'Pilih desa dari daftar hasil pencarian.';
        }
    });

    document.querySelectorAll('[data-detail]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            bukaDetail(el.getAttribute('data-detail'));
        });
    });

    @if (session('buka'))
        bukaDetail(
            @json(route('gu.show', session('buka'))),
            @json(session('ok') ?? $errors->first()),
            @json(session('ok') ? 'success' : 'danger'),
            @json($opsiUbah)
        );
    @endif
})();
</script>
@endpush