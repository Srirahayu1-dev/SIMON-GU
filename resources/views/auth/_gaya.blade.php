{{-- Gaya bersama halaman masuk, lupa kata sandi, dan reset kata sandi --}}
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
<style>
    .tautan-kembali { display: block; margin-top: 1.25rem; text-align: center; color: var(--hijau-terang); font-weight: 600; text-decoration: none; }
    .tautan-kembali:hover { text-decoration: underline; }
    .tombol-tautan { display: flex; align-items: center; justify-content: center; text-decoration: none; }
    .info a { color: inherit; font-weight: 600; }
    input[readonly] { background: #eef3ef; color: var(--redup); }
</style>