@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
{{-- Tampilkan kerangka (bentuk bayangan) sampai halaman siap, supaya tidak kosong dan tidak melompat --}}
<script>document.documentElement.classList.add('memuat');</script>
<style>
    :root {
        --hijau: #12382b;
        --hijau-terang: #1f6b4f;
        --oranye: #d9791f;
        --kertas: #f3f6f2;
    }

    /* Judul halaman: pita hijau polos bersudut tumpul */
    .lembar {
        text-align: center;
        color: #fff;
        padding: 2.25rem 1rem;
        margin-bottom: 2rem;
        background: var(--hijau);
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(18, 56, 43, .25);
    }
    .lembar h1 {
        font-size: clamp(1.4rem, 3vw, 2rem);
        font-weight: 700;
        margin: 0 0 .75rem;
    }
    .lembar p { margin: 0; color: rgba(255, 255, 255, .8); font-size: .9rem; }

    /* Jam WIB di bawah hari, tanggal, dan tahun */
    .lembar .jam-dashboard {
        margin-top: .35rem;
        font-size: 1.05rem;
        font-weight: 600;
        letter-spacing: .06em;
        font-variant-numeric: tabular-nums;   /* lebar angka sama, jam tidak bergoyang */
        color: #fff;
    }

    /* Kotak: putih, sudut tumpul, bayangan lembut */
    .kotak {
        position: relative;
        background: #fff;
        border: 0;
        border-radius: 16px;
        box-shadow: 0 2px 14px rgba(18, 56, 43, .10);
    }

    /* Kartu angka: titik warna kecil sebagai penanda, isi rata tengah */
    .stat {
        padding: 1.1rem .5rem;
        text-align: center;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .stat:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(18, 56, 43, .16); }
    .stat .titik {
        width: 10px; height: 10px;
        margin: 0 auto .6rem;
        border-radius: 50%;
        background: var(--aksen, var(--hijau));
    }
    .stat .angka { font-size: 2rem; font-weight: 700; line-height: 1.1; color: var(--hijau); }
    .stat .label { font-size: .85rem; color: #5c6b64; margin-top: .25rem; }

    /* Judul kotak: teks di tengah, tanpa garis */
    .judul-kotak {
        text-align: center;
        margin: 0 0 1rem;
        font-size: 1rem;
        font-weight: 600;
        color: var(--hijau);
    }

    /* Wadah diagram: tinggi tetap supaya tata letak tidak bergeser saat diagram muncul */
    .wadah-grafik { position: relative; height: 300px; }

    /* Tabel: tanpa garis tegak, garis datar sangat tipis */
    .tabel-halus > :not(caption) > * > * {
        border-left: 0;
        border-bottom-color: rgba(18, 56, 43, .08);
        padding: .75rem .9rem;
    }
    .tabel-halus thead th {
        border-top: 0;
        border-bottom: 1px solid rgba(18, 56, 43, .12);
        background: rgba(18, 56, 43, .05);
        color: var(--hijau);
        font-weight: 600;
    }
    .tabel-halus thead th:first-child { border-top-left-radius: 12px; }
    .tabel-halus thead th:last-child { border-top-right-radius: 12px; }


    /* ===== Tabel geser: kolom No. GU dan Pemohon terkunci di kiri ===== */
    .tabel-geser { position: relative; }
    .tabel-geser-isi { overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 12px; outline: none; }
    .tabel-geser-isi:focus-visible { box-shadow: 0 0 0 3px rgba(18, 56, 43, .25); }
    .tabel-geser .tabel-halus { border-collapse: separate; border-spacing: 0; min-width: 760px; margin: 0; }
    .tabel-geser .tabel-halus th,
    .tabel-geser .tabel-halus td { white-space: nowrap; background: #fff; }
    .tabel-geser .tabel-halus thead th { background: #f3f5f4; }
    .tabel-geser .tabel-halus tbody tr:hover > td { background: #f6f9f7; }
    .tabel-geser .kunci { position: sticky; z-index: 2; }
    .tabel-geser .kunci-1 { left: 0; min-width: 128px; }
    .tabel-geser .kunci-2 { left: var(--kol1, 128px); }
    .tabel-geser .potong { max-width: 170px; overflow: hidden; text-overflow: ellipsis; }
    /* Bayangan tipis: kiri (di sisi kolom terkunci) dan kanan (masih ada kolom lain) */
    .tabel-geser .kunci-2::after {
        content: ""; position: absolute; top: 0; bottom: 0; right: -9px; width: 9px;
        background: linear-gradient(to right, rgba(18, 56, 43, .16), rgba(18, 56, 43, 0));
        opacity: 0; transition: opacity .2s; pointer-events: none;
    }
    .tabel-geser.ada-kiri .kunci-2::after { opacity: 1; }
    .tabel-geser::after {
        content: ""; position: absolute; top: 0; bottom: 0; right: 0; width: 22px; border-radius: 0 12px 12px 0;
        background: linear-gradient(to left, rgba(18, 56, 43, .18), rgba(18, 56, 43, 0));
        opacity: 0; transition: opacity .2s; pointer-events: none; z-index: 3;
    }
    .tabel-geser.ada-kanan::after { opacity: 1; }

    /* ===== Kerangka (bentuk bayangan) saat halaman belum siap =====
       Kotak asli tetap menempati ruangnya, hanya isinya disembunyikan, jadi halaman tidak melompat. */
    .kerangka { display: none; }
    .kb { display: block; background: #e3ebe6; border-radius: 10px; }
    .lembar .kb { background: rgba(255, 255, 255, .18); }
    html.memuat .lembar > :not(.kerangka),
    html.memuat .kotak > :not(.kerangka) { visibility: hidden; }
    html.memuat .kerangka { display: flex; position: absolute; inset: 0; }
    html.memuat .kb { animation: denyut 1.4s ease-in-out infinite; }
    @keyframes denyut { 50% { opacity: .5; } }
    .kk-tengah { flex-direction: column; align-items: center; justify-content: center; gap: .7rem; }
    .kk-grafik { flex-direction: column; padding: 1rem; gap: 1rem; }
    .kk-area { flex: 1; display: flex; gap: 10px; }
    .kk-v { align-items: flex-end; padding: 0 .5rem; }
    .kk-v .kb { flex: 1; border-radius: 10px 10px 4px 4px; }
    .kk-h { flex-direction: column; justify-content: space-between; padding: 0 .25rem; }
    .kk-tabel { flex-direction: column; padding: 1rem; gap: .75rem; }

    /* Saat siap: isi muncul perlahan menggantikan kerangka */
    html.siap .lembar > :not(.kerangka),
    html.siap .kotak > :not(.kerangka) { animation: pudar-masuk .5s ease both; }
    @keyframes pudar-masuk { from { opacity: 0; } }

    @media (prefers-reduced-motion: reduce) {
        .stat { transition: none; }
        .stat:hover { transform: none; }
        html.memuat .kb { animation: none; }
        html.siap .lembar > :not(.kerangka), html.siap .kotak > :not(.kerangka) { animation: none; }
    }
</style>

<div class="lembar">
    <h1>Dashboard Monitoring GU</h1>
    <p>Kantor Pertanahan Kab. Majalengka</p>
    <p>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
    {{-- Jam WIB (jam : menit : detik), diisi dan dijalankan oleh skrip di bawah --}}
    <p class="jam-dashboard" id="jamSekarang" aria-label="Waktu saat ini (WIB)">--:--:-- WIB</p>
    <div class="kerangka kk-tengah" aria-hidden="true">
        <span class="kb" style="width: 52%; height: 30px"></span>
        <span class="kb" style="width: 32%; height: 14px"></span>
        <span class="kb" style="width: 22%; height: 14px"></span>
    </div>
</div>

<div class="row g-4 mb-4">
    @foreach ([
        ['Total GU', $total, '#1f6b4f'],
        ['Sedang diproses', $diproses, '#0d6efd'],
        ['Selesai, belum di-scan', $selesai, '#d9791f'],
        ['Sudah di-scan', $discan, '#198754'],
        ['Tertunda > 14 hari', $tertunda->count(), '#dc3545'],
    ] as [$label, $nilai, $warna])
        <div class="col-6 col-md">
            <div class="kotak stat h-100" style="--aksen: {{ $warna }}">
                <div class="titik"></div>
                <div class="angka" data-n="{{ $nilai }}">{{ $nilai }}</div>
                <div class="label">{{ $label }}</div>
                <div class="kerangka kk-tengah" aria-hidden="true">
                    <span class="kb" style="width: 12px; height: 12px; border-radius: 50%"></span>
                    <span class="kb" style="width: 56px; height: 30px"></span>
                    <span class="kb" style="width: 70%; height: 12px"></span>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="kotak p-3 h-100">
            <h2 class="judul-kotak">Jumlah GU per status</h2>
            <div class="wadah-grafik"><canvas id="cStatus"></canvas></div>
            <div class="kerangka kk-grafik" aria-hidden="true">
                <span class="kb" style="width: 46%; height: 16px; margin: 0 auto"></span>
                <div class="kk-area kk-v">
                    <span class="kb" style="height: 92%"></span><span class="kb" style="height: 92%"></span>
                    <span class="kb" style="height: 62%"></span><span class="kb" style="height: 62%"></span>
                    <span class="kb" style="height: 62%"></span><span class="kb" style="height: 62%"></span>
                    <span class="kb" style="height: 62%"></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="kotak p-3 h-100">
            <h2 class="judul-kotak">Jumlah GU per kecamatan (8 teratas)</h2>
            <div class="wadah-grafik"><canvas id="cKec"></canvas></div>
            <div class="kerangka kk-grafik" aria-hidden="true">
                <span class="kb" style="width: 56%; height: 16px; margin: 0 auto"></span>
                <div class="kk-area kk-h">
                    <span class="kb" style="width: 100%; height: 22px"></span><span class="kb" style="width: 78%; height: 22px"></span>
                    <span class="kb" style="width: 78%; height: 22px"></span><span class="kb" style="width: 78%; height: 22px"></span>
                    <span class="kb" style="width: 52%; height: 22px"></span><span class="kb" style="width: 52%; height: 22px"></span>
                    <span class="kb" style="width: 52%; height: 22px"></span><span class="kb" style="width: 52%; height: 22px"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="kotak p-3 mt-4">
    <h2 class="judul-kotak">GU tertunda (lebih dari 14 hari di satu tahap)</h2>
    <div class="tabel-geser" id="tabelTertunda">
    <div class="tabel-geser-isi" tabindex="0" role="region" aria-label="Tabel GU tertunda. Geser ke samping untuk melihat kolom lain.">
    <table class="table table-hover align-middle mb-0 tabel-halus">
        <thead><tr><th class="kunci kunci-1">No. GU</th><th class="kunci kunci-2">Pemohon</th><th>Kecamatan</th><th>Tahap</th><th>Lama</th><th></th></tr></thead>
        <tbody>
        @forelse ($tertunda as $g)
            <tr>
                <td class="kunci kunci-1">{{ $g->nomor_gu }}</td>
                <td class="kunci kunci-2"><div class="potong" title="{{ $g->nama_pemohon }}">{{ $g->nama_pemohon }}</div></td>
                <td>{{ $g->desa->kecamatan->nama_kecamatan }}</td>
                <td><span class="badge text-bg-{{ $g->status->warna }}">{{ $g->status->nama_status }}</span></td>
                <td class="text-danger fw-semibold">{{ $g->lama_hari }} hari</td>
                <td><button type="button" class="btn btn-sm btn-outline-success" data-detail="{{ route('gu.show', $g) }}">Detail</button></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Tidak ada GU yang tertunda.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    </div>
    <div class="kerangka kk-tabel" aria-hidden="true">
        <span class="kb" style="width: 48%; height: 16px; margin: 0 auto"></span>
        <span class="kb" style="width: 100%; height: 36px"></span>
        <span class="kb" style="width: 100%; height: 26px"></span>
        <span class="kb" style="width: 100%; height: 26px"></span>
        <span class="kb" style="width: 100%; height: 26px"></span>
    </div>
</div>
@include('gu._pop_detail')
@endsection

@push('script')
{{-- Tabel geser: ukur lebar kolom terkunci dan atur bayangan tepi --}}
<script>
(function () {
    var wadah = document.getElementById('tabelTertunda');
    if (!wadah) return;
    var isi = wadah.querySelector('.tabel-geser-isi');
    function perbarui() {
        var k1 = wadah.querySelector('th.kunci-1');
        if (k1) wadah.style.setProperty('--kol1', k1.getBoundingClientRect().width + 'px');
        var maks = isi.scrollWidth - isi.clientWidth;
        wadah.classList.toggle('ada-kiri', isi.scrollLeft > 2);
        wadah.classList.toggle('ada-kanan', maks > 2 && isi.scrollLeft < maks - 2);
    }
    isi.addEventListener('scroll', perbarui, { passive: true });
    window.addEventListener('resize', perbarui);
    document.addEventListener('halaman-siap', perbarui);
    if (window.ResizeObserver) new ResizeObserver(perbarui).observe(isi);
    perbarui();
})();
</script>
{{-- Jam WIB, berjalan tiap detik, format jam : menit : detik --}}
<script>
(function () {
    var el = document.getElementById('jamSekarang');
    if (!el) return;
    var fmt = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
    });
    function tick() {
        // id-ID menghasilkan 14.05.09, diganti menjadi 14:05:09
        el.textContent = fmt.format(new Date()).replace(/\./g, ':') + ' WIB';
    }
    tick();
    setInterval(tick, 1000);
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    var root = document.documentElement;
    var gerak = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Jalankan fungsi sekali, saat elemen pertama kali terlihat di layar */
    function saatTerlihat(el, fn) {
        if (!('IntersectionObserver' in window)) { fn(); return; }
        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) { io.disconnect(); fn(); }
        }, { threshold: 0.25 });
        io.observe(el);
    }

    /* Animasi angka dan diagram, dimulai setelah kerangka diganti isi asli */
    function mulaiDashboard() {
        /* ---------- Kartu angka: angka menghitung dari 0 ---------- */
        document.querySelectorAll('.stat').forEach(function (kartu, i) {
            var angka = kartu.querySelector('.angka');
            var target = parseInt(angka.getAttribute('data-n'), 10) || 0;
            if (!gerak) return;
            saatTerlihat(kartu, function () {
                var mulai = performance.now() + i * 90, lama = 1100;
                (function hitung(now) {
                    var p = Math.min(Math.max((now - mulai) / lama, 0), 1);
                    angka.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(hitung);
                })(performance.now());
            });
        });

        /* ---------- Diagram batang: tumbuh berurutan, tanpa garis kisi ---------- */
        Chart.defaults.color = '#5c6b64';
        var animasi = gerak ? {
            duration: 1000,
            easing: 'easeOutQuart',
            delay: function (ctx) { return ctx.type === 'data' && ctx.mode === 'default' ? ctx.dataIndex * 90 : 0; }
        } : false;
        var tanpaGaris = { display: false };

        saatTerlihat(document.getElementById('cStatus'), function () {
            new Chart(document.getElementById('cStatus'), {
                type: 'bar',
                data: { labels: @json($labelStatus), datasets: [{
                    label: 'Jumlah GU', data: @json($dataStatus), backgroundColor: '#1f6b4f',
                    borderRadius: 8, borderSkipped: false, maxBarThickness: 56
                }] },
                options: {
                    maintainAspectRatio: false,
                    animation: animasi,
                    plugins: { legend: { display: false }, tooltip: { cornerRadius: 10, padding: 10 } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: tanpaGaris, border: tanpaGaris },
                        x: { grid: tanpaGaris, border: tanpaGaris }
                    }
                }
            });
        });

        saatTerlihat(document.getElementById('cKec'), function () {
            new Chart(document.getElementById('cKec'), {
                type: 'bar',
                data: { labels: @json($labelKec), datasets: [{
                    label: 'Jumlah GU', data: @json($dataKec), backgroundColor: '#d9791f',
                    borderRadius: 8, borderSkipped: false, maxBarThickness: 26
                }] },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    animation: animasi,
                    plugins: { legend: { display: false }, tooltip: { cornerRadius: 10, padding: 10 } },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 }, grid: tanpaGaris, border: tanpaGaris },
                        y: { grid: tanpaGaris, border: tanpaGaris }
                    }
                }
            });
        });
    }

    /* Ganti kerangka dengan isi asli */
    var sudah = false;
    function selesai() {
        if (sudah) return;
        sudah = true;
        if (gerak) {
            document.querySelectorAll('.stat .angka').forEach(function (a) { a.textContent = '0'; });
        }
        root.classList.remove('memuat');
        root.classList.add('siap');
        setTimeout(function () { root.classList.remove('siap'); }, 700);
        document.dispatchEvent(new Event('halaman-siap'));
        mulaiDashboard();
    }

    if (!root.classList.contains('memuat')) {
        selesai();
    } else {
        /* Kerangka tampil minimal sekitar 0,45 detik agar tidak berkedip bila halaman sangat cepat */
        window.addEventListener('load', function () {
            setTimeout(selesai, Math.max(0, 450 - performance.now()));
        });
        setTimeout(selesai, 6000);   /* pengaman: kerangka tidak boleh bertahan selamanya */
    }
})();
</script>
@endpush