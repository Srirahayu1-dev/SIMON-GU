<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#12382b">
    <title>Masuk | SIMON-GU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bpn.png') }}">
    <style>
        :root {
            --hijau: #12382b;
            --hijau-terang: #1f6b4f;
            --hijau-ok: #2e9e62;
            --oranye: #d9791f;
            --kertas: #f3f6f2;
            --teks: #14261e;
            --redup: #5c6b64;
            --galat: #b3362b;
            --tepi: rgba(18, 56, 43, .22);
        }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; min-height: 100vh; min-height: 100dvh;
            background: var(--kertas); color: var(--teks);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 16px; line-height: 1.5;
        }

        /* Perpindahan antarhalaman: panel sapaan menyatu menjadi navbar di dashboard */
        @view-transition { navigation: auto; }
        ::view-transition-group(navbar) { animation-duration: .6s; animation-timing-function: cubic-bezier(.2, .8, .2, 1); }

        .layar { display: grid; grid-template-columns: minmax(380px, 5fr) 6fr; min-height: 100vh; min-height: 100dvh; }

        /* ===== Panel sapaan (kiri) ===== */
        .sapa {
            view-transition-name: navbar;
            position: relative; overflow: hidden;
            margin: 16px; border-radius: 28px;
            background: var(--hijau); color: #fff;
            padding: 3rem 3rem 2.5rem;
            display: flex; align-items: center;
        }
        .sapa::before, .sapa::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .05); pointer-events: none; }
        .sapa::before { width: 380px; height: 380px; right: -140px; top: -120px; }
        .sapa::after { width: 260px; height: 260px; left: -90px; bottom: -100px; }
        .sapa-isi { position: relative; max-width: 420px; }
        .logo { display: block; height: 72px; width: auto; margin-bottom: 1.5rem; }
        .salam { margin: 0 0 .35rem; font-size: .95rem; color: rgba(255, 255, 255, .75); }
        .sapa h1 { margin: 0 0 .75rem; font-size: clamp(1.9rem, 3.2vw, 2.6rem); line-height: 1.15; font-weight: 700; }
        .deskripsi { margin: 0 0 1.5rem; color: rgba(255, 255, 255, .82); line-height: 1.6; }
        .tahap { display: flex; flex-wrap: wrap; gap: .5rem; list-style: none; margin: 0 0 2rem; padding: 0; }
        .tahap li { background: rgba(255, 255, 255, .12); border-radius: 999px; padding: .3rem .8rem; font-size: .82rem; }
        .instansi { margin: 0; font-size: .85rem; color: rgba(255, 255, 255, .65); }

        /* ===== Formulir (kanan) ===== */
        .formulir { display: flex; align-items: center; justify-content: center; padding: 2rem 1.5rem; }
        .kartu-form { width: 100%; max-width: 400px; }
        .kartu-form h2 { margin: 0 0 .35rem; font-size: 1.6rem; font-weight: 700; color: var(--hijau); }
        .kartu-form .sub { margin: 0 0 1.75rem; color: var(--redup); }

        .bidang { margin-bottom: 1.1rem; }
        label { display: block; margin-bottom: .4rem; font-weight: 600; color: var(--hijau); font-size: .95rem; }
        input {
            width: 100%; height: 50px; padding: 0 1rem;
            border: 1px solid var(--tepi); border-radius: 14px; background: #fff;
            font: inherit; font-size: 16px; color: var(--teks);
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        input:focus { outline: none; border-color: var(--hijau-terang); box-shadow: 0 0 0 4px rgba(31, 107, 79, .18); }
        input.salah { border-color: var(--galat); box-shadow: 0 0 0 4px rgba(179, 54, 43, .12); }
        .isi { position: relative; }
        .isi input { padding-right: 6rem; }
        .lihat {
            position: absolute; right: 6px; top: 6px; height: 38px; padding: 0 .75rem;
            border: 0; border-radius: 10px; background: transparent;
            color: var(--hijau-terang); font: inherit; font-size: .85rem; font-weight: 600; cursor: pointer;
        }
        .lihat:hover { background: rgba(31, 107, 79, .08); }
        .galat { margin: .45rem 0 0; min-height: 1.4em; font-size: .9rem; color: var(--galat); }
        #galatSandi { min-height: 2.8em; }   /* ruang untuk 2 baris pesan agar tombol tidak melompat */

        .info { border-radius: 14px; padding: .7rem .9rem; font-size: .9rem; margin-bottom: 1rem; }
        .info[hidden] { display: none; }
        .info.bahaya { background: #fbe9e7; color: #8c2a20; }
        .info.ok { background: #e1f3e8; color: #17623b; }

        .tombol {
            position: relative; width: 100%; height: 52px; margin-top: .4rem;
            display: flex; align-items: center; justify-content: center; gap: .6rem;
            border: 0; border-radius: 14px; background: var(--hijau-terang); color: #fff;
            font: inherit; font-size: 1rem; font-weight: 600; cursor: pointer;
            transition: background .35s ease, transform .2s ease;
        }
        .tombol:hover { background: var(--hijau); }
        .tombol:active { transform: scale(.98); }
        .tombol:disabled { cursor: default; }
        .tombol:focus-visible, .lihat:focus-visible { outline: 3px solid var(--oranye); outline-offset: 2px; }
        .putar { display: none; width: 20px; height: 20px; border: 3px solid rgba(255, 255, 255, .35); border-top-color: #fff; border-radius: 50%; animation: putar .8s linear infinite; }
        .cek { display: none; width: 24px; height: 24px; }
        .cek path { fill: none; stroke: #fff; stroke-width: 3.5; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 30; stroke-dashoffset: 30; }
        .tombol[data-state="loading"] .putar { display: block; }
        .tombol[data-state="ok"] { background: var(--hijau-ok); }
        .tombol[data-state="ok"] .cek { display: block; }
        .tombol[data-state="ok"] .cek path { animation: gambar-cek .45s ease forwards; }
        @keyframes putar { to { transform: rotate(360deg); } }
        @keyframes gambar-cek { to { stroke-dashoffset: 0; } }

        .bantuan { margin: 1.25rem 0 0; font-size: .88rem; color: var(--redup); text-align: center; }
        .bantuan a { color: var(--hijau-terang); font-weight: 600; text-decoration: none; }
        .bantuan a:hover { text-decoration: underline; }

        /* Form bergoyang tipis saat kata sandi belum cocok */
        .goyang { animation: goyang .45s cubic-bezier(.36, .07, .19, .97); }
        @keyframes goyang { 0%, 100% { transform: translateX(0); } 15% { transform: translateX(-6px); } 30% { transform: translateX(5px); } 45% { transform: translateX(-4px); } 60% { transform: translateX(3px); } 75% { transform: translateX(-2px); } }

        /* Masuk halaman: kartu naik pelan */
        .kartu-form { animation: naik .6s cubic-bezier(.2, .8, .2, 1) backwards; }
        @keyframes naik { from { opacity: 0; transform: translateY(18px); } }

        /* Cadangan untuk browser tanpa View Transitions: panel naik ke atas dan memudar */
        body.keluar .kartu-form { opacity: 0; transform: translateX(28px); transition: opacity .4s ease, transform .5s cubic-bezier(.2, .8, .2, 1); }
        body.keluar .sapa { opacity: 0; transform: translateY(-70%) scale(.4); transform-origin: top center; transition: transform .6s cubic-bezier(.2, .8, .2, 1), opacity .5s ease .1s; }

        /* ===== HP: panel menjadi header kecil, formulir langsung terlihat tanpa menggulir ===== */
        @media (max-width: 899px) {
            .layar { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .sapa { margin: 12px 12px 0; padding: .9rem 1.1rem; border-radius: 20px; }
            .sapa::before, .sapa::after { display: none; }
            .sapa-isi { display: flex; align-items: center; gap: .8rem; max-width: none; }
            .logo { height: 44px; margin: 0; }
            .salam, .deskripsi, .tahap, .instansi { display: none; }
            .sapa h1 { margin: 0; font-size: 1.15rem; }
            .formulir { align-items: flex-start; padding: 1.25rem 1.1rem 1.5rem; }
            .kartu-form h2 { font-size: 1.3rem; }
            .kartu-form .sub { display: none; }
        }
        @media (max-height: 620px) and (max-width: 899px) {
            .bidang { margin-bottom: .7rem; }
            input { height: 46px; }
            .kartu-form h2 { margin-bottom: .75rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .kartu-form, .goyang, .putar, .tombol, body.keluar .kartu-form, body.keluar .sapa { animation: none; transition: none; }
            .putar { animation: putar 1.6s linear infinite; }
        }
    </style>
</head>
<body>
@php
    $pesanServer = $errors->first();
    $karenaSandi = $pesanServer && preg_match('/salah|tidak cocok|tidak sesuai|invalid|credentials|kata sandi|password/i', $pesanServer);
    $fokusSandi = $errors->any() && old('username');
@endphp

<main class="layar">
    {{-- Panel sapaan --}}
    <section class="sapa" id="panelSapa">
        <div class="sapa-isi">
            <img src="{{ asset('images/logo-bpn.png') }}" alt="Logo BPN" class="logo">
            <div>
                <p class="salam" id="salam">Selamat datang</p>
                <h1>Selamat datang kembali</h1>
                <p class="deskripsi">Pantau progres gambar ukur di Kantor Pertanahan Kabupaten Majalengka, dari pengukuran sampai arsip, dalam satu tempat.</p>
                <ul class="tahap" aria-label="Tahapan yang dipantau">
                    <li>Pengukuran</li><li>Penggambaran</li><li>Pemeriksaan</li><li>Scan</li><li>Arsip</li>
                </ul>
                <p class="instansi">SIMON-GU &middot; Monitoring Gambar Ukur</p>
            </div>
        </div>
    </section>

    {{-- Formulir --}}
    <section class="formulir">
        <div class="kartu-form" id="kartuForm">
            <h2>Masuk ke akun Anda</h2>
            <p class="sub">Gunakan username dan kata sandi dari Admin.</p>

            @if (session('status'))
                <div class="info ok" role="status">{{ session('status') }}</div>
            @endif

            <div id="infoForm" class="info bahaya" role="status" aria-live="polite" @if (! ($pesanServer && ! $karenaSandi)) hidden @endif>{{ ($pesanServer && ! $karenaSandi) ? $pesanServer : '' }}</div>

            <form method="POST" action="{{ route('login') }}" id="formMasuk" novalidate>
                @csrf
                <div class="bidang">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}"
                           autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false"
                           enterkeyhint="next" @if (! $fokusSandi) autofocus @endif>
                    <p class="galat" id="galatUser" role="alert"></p>
                </div>
                <div class="bidang">
                    <label for="password">Kata sandi</label>
                    <div class="isi">
                        <input id="password" name="password" type="password"
                               autocomplete="current-password" autocapitalize="none" autocorrect="off" spellcheck="false"
                               enterkeyhint="go" @if ($fokusSandi) autofocus @endif>
                        <button type="button" class="lihat" id="lihatSandi" aria-pressed="false" aria-controls="password">Tampilkan</button>
                    </div>
                    <p class="galat" id="galatSandi" role="alert">@if ($karenaSandi)Passwordnya belum cocok. Coba lagi atau reset lewat Admin.@endif</p>
                </div>

                <button type="submit" class="tombol" id="tombolMasuk" data-state="idle">
                    <span class="putar" aria-hidden="true"></span>
                    <svg class="cek" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    <span id="teksTombol">Masuk</span>
                </button>
            </form>

            <p class="bantuan">Lupa kata sandi? Minta reset lewat Admin.<br>Akun Admin? <a href="{{ route('password.request') }}">Reset lewat email</a></p>
        </div>
    </section>
</main>

<div id="dataGalat" hidden data-pesan="{{ $pesanServer }}" data-detik="{{ (int) session('kunci_detik') }}"></div>

<script>
(function () {
    var $ = function (s) { return document.querySelector(s); };
    var form = $('#formMasuk'), user = $('#username'), pass = $('#password'),
        tombol = $('#tombolMasuk'), teksTombol = $('#teksTombol'), kartu = $('#kartuForm'),
        info = $('#infoForm'), gUser = $('#galatUser'), gSandi = $('#galatSandi'), lihat = $('#lihatSandi');
    var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var adaVT = 'CSSViewTransitionRule' in window;
    var sibuk = false, timer = null, kunciSampai = 0;
    var PESAN_SANDI = 'Passwordnya belum cocok. Coba lagi atau reset lewat Admin.';
    var POLA_SANDI = /salah|tidak cocok|tidak sesuai|invalid|credentials|kata sandi|password/i;

    /* Sapaan sesuai jam */
    var jam = new Date().getHours();
    $('#salam').textContent = jam < 11 ? 'Selamat pagi' : jam < 15 ? 'Selamat siang' : jam < 18 ? 'Selamat sore' : 'Selamat malam';

    function ubah(state) {
        tombol.setAttribute('data-state', state);
        teksTombol.textContent = state === 'loading' ? 'Memeriksa...' : state === 'ok' ? 'Berhasil' : 'Masuk';
        tombol.disabled = state !== 'idle';
    }
    function tampilInfo(teks, jenis) {
        info.className = 'info ' + (jenis || 'bahaya');
        info.textContent = teks;
        info.hidden = false;
    }
    function bersih() {
        user.classList.remove('salah'); pass.classList.remove('salah');
        user.removeAttribute('aria-invalid'); pass.removeAttribute('aria-invalid');
        gUser.textContent = ''; gSandi.textContent = '';
        if (!kunciSampai || Date.now() >= kunciSampai) { info.hidden = true; }
    }
    function goyang() {
        if (!kurangiGerak) { kartu.classList.remove('goyang'); void kartu.offsetWidth; kartu.classList.add('goyang'); }
        if (navigator.vibrate) { navigator.vibrate([25, 45, 25]); }
    }
    function galatSandi(teks) {
        gSandi.textContent = teks;
        pass.classList.add('salah'); pass.setAttribute('aria-invalid', 'true');
        goyang();
        pass.value = '';
        pass.focus();
    }
    function tampilkanPesan(pesan) {
        if (!pesan || POLA_SANDI.test(pesan)) { galatSandi(PESAN_SANDI); }
        else { tampilInfo(pesan, 'bahaya'); goyang(); pass.value = ''; pass.focus(); }
    }

    function mulaiKunci(detik) {
        clearInterval(timer);
        kunciSampai = Date.now() + detik * 1000;
        tombol.disabled = true;
        function detak() {
            var sisa = Math.ceil((kunciSampai - Date.now()) / 1000);
            if (sisa <= 0) {
                clearInterval(timer); kunciSampai = 0;
                tampilInfo('Waktu tunggu selesai. Silakan coba masuk lagi.', 'ok');
                tombol.disabled = false;
                return;
            }
            info.className = 'info bahaya'; info.hidden = false;
            info.innerHTML = 'Terlalu banyak percobaan. Coba lagi dalam <strong>' + sisa + '</strong> detik.';
        }
        detak(); timer = setInterval(detak, 1000);
    }

    function berhasil(url) {
        ubah('ok');
        try { sessionStorage.setItem('simonGuSapa', '1'); } catch (e) {}
        if (navigator.vibrate) { navigator.vibrate(15); }
        setTimeout(function () {
            if (!adaVT && !kurangiGerak) {
                document.body.classList.add('keluar');
                setTimeout(function () { location.assign(url); }, 550);
            } else {
                location.assign(url);
            }
        }, kurangiGerak ? 200 : 750);
    }

    function gagal(html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var d = doc.getElementById('dataGalat');
        var pesan = d ? d.getAttribute('data-pesan') : '';
        var detik = d ? parseInt(d.getAttribute('data-detik') || '0', 10) : 0;
        ubah('idle'); sibuk = false;
        if (detik > 0) { mulaiKunci(detik); goyang(); return; }
        tampilkanPesan(pesan);
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (sibuk) { return; }
        bersih();
        if (!user.value.trim()) {
            gUser.textContent = 'Isi username dulu ya.'; user.classList.add('salah'); user.focus(); return;
        }
        if (!pass.value) {
            gSandi.textContent = 'Isi kata sandinya dulu ya.'; pass.classList.add('salah'); pass.focus(); return;
        }
        sibuk = true; ubah('loading');

        fetch(form.action, {
            method: 'POST', body: new FormData(form), credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (res) {
            if (res.status === 419) { throw { kode: 419 }; }
            if (res.status === 429) {
                var d = parseInt(res.headers.get('Retry-After') || '60', 10);
                ubah('idle'); sibuk = false; mulaiKunci(isNaN(d) ? 60 : d); goyang(); return;
            }
            var tujuan = new URL(res.url), asal = new URL(form.action);
            if (res.ok && tujuan.pathname !== asal.pathname) { berhasil(res.url); return; }
            return res.text().then(gagal);
        }).catch(function (err) {
            ubah('idle'); sibuk = false;
            if (err && err.kode === 419) {
                tampilInfo('Halaman ini sudah terlalu lama dibuka. Memuat ulang...', 'bahaya');
                setTimeout(function () { location.reload(); }, 1400);
            } else {
                tampilInfo('Koneksi sedang bermasalah. Periksa jaringan lalu coba lagi.', 'bahaya');
            }
        });
    });

    /* Enter di username langsung pindah ke kata sandi */
    user.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (user.value.trim()) { pass.focus(); }
            else { gUser.textContent = 'Isi username dulu ya.'; user.classList.add('salah'); }
        }
    });
    user.addEventListener('input', function () { user.classList.remove('salah'); user.removeAttribute('aria-invalid'); gUser.textContent = ''; });
    pass.addEventListener('input', function () { pass.classList.remove('salah'); pass.removeAttribute('aria-invalid'); gSandi.textContent = ''; });

    lihat.addEventListener('click', function () {
        var tampil = pass.type === 'password';
        pass.type = tampil ? 'text' : 'password';
        lihat.textContent = tampil ? 'Sembunyikan' : 'Tampilkan';
        lihat.setAttribute('aria-pressed', tampil ? 'true' : 'false');
        pass.focus();
    });

    /* Kembali lewat tombol Back: keadaan formulir dipulihkan */
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { document.body.classList.remove('keluar'); ubah('idle'); sibuk = false; }
    });

    /* Keadaan awal dari server (misalnya login terkunci) */
    @if (session('kunci_detik'))
        mulaiKunci({{ (int) session('kunci_detik') }});
    @endif
    @if ($fokusSandi)
        pass.focus();
        @if ($karenaSandi) goyang(); @endif
    @endif
})();
</script>
</body>
</html>