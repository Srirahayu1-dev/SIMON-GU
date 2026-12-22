<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'SIMON-GU') | SIMON-GU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bpn.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>if (!('CSSViewTransitionRule' in window)) document.documentElement.classList.add('tanpa-vt');</script>
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('js-anim');
    </script>
    {{-- Ingat pilihan sidebar (besar atau kecil) sebelum halaman digambar, supaya tidak berkedip --}}
    <script>
        try { if (localStorage.getItem('simonGuSidebarKecil') === '1') document.documentElement.classList.add('sidebar-kecil'); } catch (e) {}
    </script>
    <style>
        /* ===== Tema "lembar gambar ukur" untuk seluruh halaman ===== */
        :root {
            --hijau: #12382b;
            --hijau-terang: #1f6b4f;
            --oranye: #d9791f;
            --kertas: #f3f6f2;
            --garis: rgba(18, 56, 43, .07);
            --garis-tebal: rgba(18, 56, 43, .15);
            --garis-bingkai: rgba(18, 56, 43, .55);
            --lebar-sidebar: 264px;
        }

        /* Latar polos, tanpa garis-garis */
        body.bg-light { background-color: var(--kertas) !important; background-image: none !important; }

        /* Judul halaman: tanpa garis hiasan */
        main h1.h4 { color: var(--hijau); font-weight: 700; margin-bottom: 1.25rem !important; }
        main h1::before, main h1::after, main h2::before, main h2::after, main h3::before, main h3::after {
            content: none !important; display: none !important;
        }

        /* Kotak: sudut tumpul, tanpa bingkai ganda */
        main .card, main .card.shadow-sm {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 14px rgba(18, 56, 43, .10) !important;
        }
        main .card::before, main .card::after { display: none !important; }
        /* Tanpa garis luar (outline) hiasan; cincin fokus keyboard tetap ada */
        main *:not(:focus-visible), .modal-content *:not(:focus-visible) { outline: none !important; }

        /* Tabel: tanpa garis tegak, garis datar tipis */
        main .card .table > :not(caption) > * > * { border-left: 0; border-bottom-color: rgba(18, 56, 43, .08); }
        main .card .table thead th {
            border-top: 0;
            border-bottom: 1px solid rgba(18, 56, 43, .12);
            background: rgba(18, 56, 43, .05);
        }
        main .card .table thead th:first-child { border-top-left-radius: 12px; }
        main .card .table thead th:last-child { border-top-right-radius: 12px; }

        /* Isian dan tombol bersudut tumpul, warna utama hijau */
        .btn, .form-control, .form-select, .input-group-text { border-radius: 12px !important; }
        .alert { border-radius: 14px !important; }
        .page-link, .page-item:first-child .page-link, .page-item:last-child .page-link { border-radius: 10px !important; }
        .badge { border-radius: 999px !important; }
        .dropdown-menu, .list-group, .toast { border-radius: 14px; }
        .progress { border-radius: 999px; }
        .form-control, .form-select { border-color: rgba(18, 56, 43, .25); }
        .form-control:focus, .form-select:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px rgba(31, 107, 79, .25);
        }
        .btn-primary, .btn-success {
            --bs-btn-bg: var(--hijau-terang); --bs-btn-border-color: var(--hijau-terang);
            --bs-btn-hover-bg: var(--hijau); --bs-btn-hover-border-color: var(--hijau);
            --bs-btn-active-bg: var(--hijau); --bs-btn-active-border-color: var(--hijau);
            --bs-btn-disabled-bg: var(--hijau-terang); --bs-btn-disabled-border-color: var(--hijau-terang);
        }
        .btn-outline-primary, .btn-outline-success {
            --bs-btn-color: var(--hijau-terang); --bs-btn-border-color: var(--hijau-terang);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--hijau-terang); --bs-btn-hover-border-color: var(--hijau-terang);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--hijau-terang); --bs-btn-active-border-color: var(--hijau-terang);
        }
        a { color: var(--hijau-terang); }
        a:hover { color: var(--hijau); }
        .page-item.active .page-link { background-color: var(--hijau-terang); border-color: var(--hijau-terang); }
        .page-link { color: var(--hijau-terang); }

        /* Pop-up bersudut tumpul */
        .modal-content { border: 0; border-radius: 20px; box-shadow: 0 12px 40px rgba(0, 0, 0, .22); }
        .modal-header, .modal-footer { border-color: rgba(18, 56, 43, .10); }

        /* Kaki halaman */
        .kaki-halaman { color: #5c6b64; font-size: .85rem; }
        .kaki-halaman .garis-ganda { display: none; }

        /* ===== Sidebar kiri (hijau tua seperti navbar sebelumnya) =====
           Bisa diperkecil menjadi deretan ikon lewat tombol panah di kepala sidebar. */
        .sidebar {
            position: fixed; top: 16px; left: 16px; bottom: 16px; z-index: 1030;
            width: var(--lebar-sidebar);
            display: flex; flex-direction: column;
            padding: 1.1rem .9rem .9rem;
            border-radius: 1.5rem;
            background: var(--hijau);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
            overflow-y: auto; overflow-x: hidden; white-space: nowrap;
            transition: width .35s cubic-bezier(.2, .8, .2, 1);
        }
        .sb-kepala { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; padding-bottom: 1rem; }
        .sb-brand { flex: 1; min-width: 0; display: flex; align-items: center; gap: .75rem; padding: 0 .4rem; text-decoration: none; color: #fff; }
        .sb-brand img { height: 36px; width: auto; flex: none; }
        .sb-brand b { display: block; font-size: 1.1rem; line-height: 1.15; color: #fff; }
        .sb-brand span { min-width: 0; }
        .sb-brand small { display: block; white-space: normal; color: rgba(255, 255, 255, .65); font-size: .7rem; line-height: 1.25; }
        .sb-toggle {
            flex: none; width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center;
            border: 1px solid rgba(255, 255, 255, .30); background: rgba(255, 255, 255, .10); color: #fff;
            transition: background .2s ease, transform .2s ease;
        }
        .sb-toggle:hover { background: rgba(255, 255, 255, .22); transform: scale(1.08); }
        .sb-toggle i { display: block; line-height: 1; transition: transform .35s cubic-bezier(.2, .8, .2, 1); }
        .sb-label {
            margin: .4rem .6rem .5rem; padding-top: .9rem;
            border-top: 1px solid rgba(255, 255, 255, .14);
            font-size: .7rem; font-weight: 600; letter-spacing: .18em; color: rgba(255, 255, 255, .55);
        }
        .sb-menu { display: flex; flex-direction: column; gap: .3rem; }
        .menu-link {
            display: flex; align-items: center; gap: .85rem;
            padding: .65rem .85rem; border-radius: 999px;
            color: rgba(255, 255, 255, .85); text-decoration: none;
            transition: background .25s ease, transform .25s ease, color .25s ease;
        }
        .menu-link i { font-size: 1.1rem; width: 1.4rem; text-align: center; line-height: 1; }
        .menu-link:hover { background: rgba(255, 255, 255, .16); color: #fff; transform: translateX(3px); }
        .menu-link.active { background: rgba(255, 255, 255, .18); color: #fff; font-weight: 600; }

        .sb-bawah { margin-top: auto; padding-top: .9rem; border-top: 1px solid rgba(255, 255, 255, .14); }
        .sb-user { display: flex; align-items: center; gap: .7rem; padding: .2rem .35rem .75rem; color: #fff; }
        .sb-avatar {
            flex: none; width: 38px; height: 38px; border-radius: 50%;
            display: grid; place-items: center;
            background: rgba(255, 255, 255, .18); color: #fff; font-weight: 700; font-size: .82rem;
        }
        .sb-nama { font-weight: 600; font-size: .88rem; line-height: 1.2; }
        .sb-peran { color: rgba(255, 255, 255, .6); font-size: .75rem; }
        .sb-aksi { display: flex; flex-direction: column; gap: .4rem; }
        .sb-btn {
            display: flex; align-items: center; gap: .6rem; width: 100%;
            padding: .45rem .8rem; border-radius: 999px !important;
            font-size: .85rem; text-align: left;
            border: 1px solid rgba(255, 255, 255, .35); background: transparent; color: #fff;
            transition: background .25s ease, color .25s ease, transform .25s ease;
        }
        .sb-btn:hover { background: rgba(255, 255, 255, .16); color: #fff; transform: translateY(-2px); }

        /* ===== Letak halaman: konten di kanan sidebar ===== */
        @media (min-width: 992px) {
            body { padding-left: calc(var(--lebar-sidebar) + 32px); padding-right: 16px; }
            .topbar-hp, .lapis-sidebar { display: none; }
        }

        /* ===== Sidebar diperkecil (layar >= 992 piksel): hanya ikon =====
           Dibuka-tutup lewat tombol panah di kepala sidebar; pilihan diingat di browser. */
        @media (min-width: 992px) {
            html.sidebar-kecil { --lebar-sidebar: 76px; }
            html.sidebar-kecil .sidebar { padding: 1.1rem .6rem 1rem; align-items: center; }
            html.sidebar-kecil .sb-kepala { flex-direction: column; align-items: center; gap: .7rem; padding-bottom: .6rem; }
            html.sidebar-kecil .sb-brand { flex: none; padding: 0; }
            html.sidebar-kecil .sb-brand span,
            html.sidebar-kecil .menu-link span,
            html.sidebar-kecil .sb-user > div:last-child,
            html.sidebar-kecil .sb-btn span { display: none; }
            html.sidebar-kecil .sb-toggle i { transform: rotate(180deg); }
            html.sidebar-kecil .sb-label { font-size: 0; letter-spacing: 0; width: 36px; margin: .4rem 0 .6rem; padding-top: 0; }
            html.sidebar-kecil .sb-menu { align-items: center; }
            html.sidebar-kecil .menu-link { width: 46px; height: 46px; padding: 0; justify-content: center; border-radius: 50%; }
            html.sidebar-kecil .menu-link:hover { transform: none; }
            html.sidebar-kecil .sb-bawah { width: 100%; }
            html.sidebar-kecil .sb-user { justify-content: center; padding: .25rem 0 .6rem; }
            html.sidebar-kecil .sb-aksi { align-items: center; }
            html.sidebar-kecil .sb-btn { width: 42px; height: 42px; padding: 0; justify-content: center; border-radius: 50% !important; }
        }

        /* Layar kecil: sidebar menjadi panel geser, dibuka lewat tombol menu di bilah atas */
        @media (max-width: 991.98px) {
            body { padding-top: 80px; }
            .sidebar {
                transform: translateX(calc(-100% - 24px));
                transition: transform .35s cubic-bezier(.2, .8, .2, 1);
                z-index: 1060; width: min(300px, calc(100% - 32px));
            }
            html.sidebar-buka .sidebar { transform: none; }
            .sb-toggle { display: none; }
            .lapis-sidebar {
                position: fixed; inset: 0; z-index: 1055; background: rgba(0, 0, 0, .35);
                opacity: 0; pointer-events: none; transition: opacity .3s ease;
            }
            html.sidebar-buka .lapis-sidebar { opacity: 1; pointer-events: auto; }
            .topbar-hp {
                position: fixed; top: 12px; left: 12px; right: 12px; z-index: 1030;
                display: flex; align-items: center; gap: .75rem;
                padding: .45rem .75rem; border-radius: 1.25rem;
                background: var(--hijau); color: #fff;
                box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
            }
            .topbar-hp button {
                border: 0; background: rgba(255, 255, 255, .14); color: #fff;
                width: 40px; height: 40px; border-radius: 50%; font-size: 1.3rem; display: grid; place-items: center;
            }
            .topbar-hp img { height: 30px; }
            .topbar-hp b { color: #fff; }
        }

        @media (prefers-reduced-motion: reduce) {
            .menu-link, .sb-btn, .sb-toggle, .sb-toggle i, .sidebar, .lapis-sidebar, body { transition: none; }
            .menu-link:hover, .sb-btn:hover { transform: none; }
        }

        /* Saat dicetak: tanpa latar kertas, bingkai, sidebar, dan bilah atas */
        @media print {
            body { padding: 0 !important; }
            .sidebar, .topbar-hp, .lapis-sidebar { display: none !important; }
            body.bg-light { background-image: none !important; background-color: #fff !important; }
            main .card, main .card.shadow-sm { box-shadow: none !important; outline: none !important; border: 0 !important; }
            .kaki-halaman { display: none; }
        }

        /* ===== Animasi slide: perpindahan halaman ===== */
        @view-transition { navigation: auto; }
        .sidebar { view-transition-name: navbar; } /* sidebar tetap diam, hanya isi halaman yang bergeser */
        ::view-transition-old(root) { animation: .25s ease both geser-keluar; }
        ::view-transition-new(root) { animation: .38s cubic-bezier(.2, .8, .2, 1) both geser-masuk; }
        /* Panel sapaan di halaman login menyatu menjadi sidebar */
        ::view-transition-group(navbar) { animation-duration: .6s; animation-timing-function: cubic-bezier(.2, .8, .2, 1); }
        @keyframes geser-keluar { to   { opacity: 0; transform: translateX(-30px); } }
        @keyframes geser-masuk  { from { opacity: 0; transform: translateX(30px); } }

        /* Cadangan untuk browser tanpa View Transitions: halaman baru masuk dari kanan */
        @keyframes halaman-masuk { from { opacity: 0; transform: translateX(30px); } }
        html.tanpa-vt main.container, html.tanpa-vt footer.kaki-halaman {
            animation: halaman-masuk .38s cubic-bezier(.2, .8, .2, 1) backwards;
        }

        /* ===== Pop-up sebagai side drawer =====
           Semua pop-up (Bootstrap modal) meluncur dari kanan ke kiri. Halaman utama tetap terlihat
           di sebelah kirinya, hanya diberi lapisan gelap tipis. Klik di luar drawer untuk menutup. */
        .modal-backdrop { --bs-backdrop-opacity: .4; }   /* hanya dipakai pop-up konfirmasi di tengah */
        .modal .modal-dialog,
        .modal .modal-dialog-centered,
        .modal .modal-dialog-scrollable {
            position: fixed; top: 0; right: 0; bottom: 0; left: auto;
            margin: 0 !important; min-height: 100%; height: 100%;
            width: min(480px, 100%); max-width: none;
        }
        .modal .modal-dialog.modal-sm { width: min(380px, 100%); }
        .modal .modal-dialog.modal-lg { width: min(640px, 100%); }
        .modal .modal-dialog.modal-xl { width: min(800px, 100%); }
        .modal .modal-content {
            height: 100%; max-height: 100%;
            border-radius: 24px 0 0 24px;
            box-shadow: -14px 0 40px rgba(18, 56, 43, .20);
        }
        .modal .modal-body { flex: 1 1 auto; overflow-y: auto; overscroll-behavior: contain; }
        .modal.fade { transition: opacity .4s ease; }
        .modal.fade .modal-dialog {
            opacity: 1;
            transform: translateX(100%);
            transition: transform .42s cubic-bezier(.2, .8, .2, 1);
        }
        .modal.show .modal-dialog { transform: none; }

        /* ===== Mode layar terbelah (>= 992 piksel) =====
           Saat drawer terbuka, layar dibagi dua: halaman utama di kiri dan drawer menempel di tepi kanan.
           Halaman tetap bisa digulir dan dipakai; sidebar tetap di tempatnya. */
        @media (min-width: 992px) {
            body { transition: padding-left .35s cubic-bezier(.2, .8, .2, 1), padding-right .42s cubic-bezier(.2, .8, .2, 1); }
            html.drawer-buka body { padding-right: var(--lebar-drawer) !important; overflow: auto !important; }

            .modal { pointer-events: none; }                       /* halaman di kiri tetap bisa diklik */
            .modal .modal-content { border-radius: 0; box-shadow: none; }
        }

        /* ===== Pop-up konfirmasi (Nonaktifkan, Pulihkan, dan sejenisnya): kecil di tengah layar =====
           Ukurannya mengikuti isi pertanyaan, tidak memakai drawer. Dipasang otomatis oleh skrip untuk pop-up
           tanpa isian; tambahkan class "modal-tengah" pada elemen .modal untuk memaksa, atau
           atribut data-drawer untuk memaksa drawer. */
        .modal.modal-tengah { pointer-events: auto; }
        .modal.modal-tengah .modal-dialog {
            position: relative; top: auto; right: auto; bottom: auto; left: auto;
            width: fit-content; min-width: min(340px, calc(100% - 24px)); max-width: min(460px, calc(100% - 24px));
            height: auto; min-height: calc(100% - 3.5rem);
            margin: 1.75rem auto !important;
            display: flex; align-items: center;
        }
        .modal.modal-tengah .modal-content {
            height: auto; max-height: none; border-radius: 24px;
            box-shadow: 0 20px 50px rgba(18, 56, 43, .25);
        }
        .modal.modal-tengah.fade .modal-dialog {
            opacity: 0; transform: translateY(24px) scale(.96);
            transition: transform .35s cubic-bezier(.2, .8, .2, 1), opacity .25s ease;
        }
        .modal.modal-tengah.show .modal-dialog { opacity: 1; transform: none; }

        /* ===== Sapaan setelah masuk: "Halo, Admin" muncul sebentar di atas konten ===== */
        .sapaan-masuk {
            position: fixed; top: 24px; z-index: 1065;
            left: calc(var(--lebar-sidebar) + 32px + (100% - var(--lebar-sidebar) - 48px - var(--lebar-drawer, 0px)) / 2);
            display: flex; align-items: center; gap: .6rem; max-width: calc(100% - 24px);
            padding: .6rem 1.1rem; border-radius: 999px;
            background: #fff; color: var(--hijau); font-size: .92rem;
            box-shadow: 0 10px 30px rgba(18, 56, 43, .18);
            opacity: 0; transform: translate(-50%, -14px); pointer-events: none;
            transition: opacity .45s ease, transform .55s cubic-bezier(.2, .8, .2, 1);
        }
        @media (max-width: 991.98px) { .sapaan-masuk { left: 50%; top: 80px; } }
        .sapaan-masuk[hidden] { display: none; }
        .sapaan-masuk.tampil { opacity: 1; transform: translate(-50%, 0); }
        .sapaan-masuk span { color: #5c6b64; }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-old(root), ::view-transition-new(root) { animation: none; }
            html.tanpa-vt main.container, html.tanpa-vt footer.kaki-halaman { animation: none; }
            .modal.fade, .modal.fade .modal-dialog { transition: none; }
            .sapaan-masuk { transition: none; }
            .modal.fade .modal-dialog { transform: none; }
        }

        /* ===== Lenis: smooth scroll ===== */
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        .lenis.lenis-scrolling iframe { pointer-events: none; }

        /* ===== GSAP + ScrollTrigger: judul muncul per kata ===== */
        .kata-luar { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .14em; margin-bottom: -.14em; }
        .kata { display: inline-block; will-change: transform; }

        /* ===== Motion: kartu muncul saat terlihat (disembunyikan dulu, lalu dianimasikan) ===== */
        html.js-anim main .card:not(.modal .card),
        html.js-anim main .alert:not(.modal .alert) { opacity: 0; }

        /* Kelas bantu dari skrip perapi (menghapus pola dan garis hiasan bawaan halaman) */
        .tanpa-pola::before, .tanpa-pola::after { background-image: none !important; }
        .tanpa-garis::before, .tanpa-garis::after { display: none !important; }

        @media print {
            html.js-anim main .card, html.js-anim main .alert { opacity: 1 !important; transform: none !important; }
            .kata, .kata-luar { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="bg-light">
@php
    $pengguna = auth()->user();
    $namaPeran = ['admin' => 'Admin', 'ukur' => 'Petugas Ukur', 'arsip' => 'Petugas Arsip', 'pimpinan' => 'Pimpinan'][$pengguna->role] ?? ucfirst($pengguna->role);
    $inisial = collect(preg_split('/\s+/', trim($pengguna->name)))->filter()->take(2)
        ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
@endphp

{{-- Bilah atas untuk layar kecil: tombol membuka sidebar --}}
<div class="topbar-hp">
    <button type="button" id="btnSidebar" aria-label="Buka atau tutup menu" aria-controls="navUtama"><i class="bi bi-list"></i></button>
    <img src="{{ asset('images/logo-bpn.png') }}" alt="Logo BPN"><b>SIMON-GU</b>
</div>
<div class="lapis-sidebar" id="lapisSidebar"></div>

<aside class="sidebar" id="navUtama" aria-label="Menu utama">
    <div class="sb-kepala">
        <a class="sb-brand" href="{{ route('dashboard') }}" title="SIMON-GU">
            <img src="{{ asset('images/logo-bpn.png') }}" alt="Logo BPN">
            <span><b>SIMON-GU</b><small>Kantor Pertanahan Kab. Majalengka</small></span>
        </a>
        <button type="button" class="sb-toggle" id="btnKecil" title="Perkecil menu" aria-label="Perkecil atau perbesar menu"
                aria-controls="navUtama" aria-expanded="true"><i class="bi bi-chevron-left"></i></button>
    </div>

    <div class="sb-label">NAVIGASI</div>
    <nav class="sb-menu">
        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" title="Dashboard">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a class="menu-link {{ request()->routeIs('gu.*') ? 'active' : '' }}" href="{{ route('gu.index') }}" title="Data GU">
            <i class="bi bi-card-list"></i><span>Data GU</span>
        </a>
        <a class="menu-link {{ request()->routeIs('arsip.*') ? 'active' : '' }}" href="{{ route('arsip.index') }}" title="Scan dan arsip">
            <i class="bi bi-archive"></i><span>Scan dan arsip</span>
        </a>
        <a class="menu-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}" title="Laporan">
            <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span>
        </a>
        @if ($pengguna->role === 'admin')
            <a class="menu-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}" href="{{ route('pengguna.index') }}" title="Pengguna">
                <i class="bi bi-people"></i><span>Pengguna</span>
            </a>
            <a class="menu-link {{ request()->routeIs('gu-terhapus.*') ? 'active' : '' }}" href="{{ route('gu-terhapus.index') }}" title="GU Terhapus">
                <i class="bi bi-trash3"></i><span>GU Terhapus</span>
            </a>
        @endif
    </nav>

    <div class="sb-bawah">
        <div class="sb-user" title="{{ $pengguna->name }} ({{ $pengguna->role }})">
            <div class="sb-avatar">{{ $inisial }}</div>
            <div>
                <div class="sb-nama">{{ $pengguna->name }}</div>
                <div class="sb-peran">{{ $namaPeran }}</div>
            </div>
        </div>
        <div class="sb-aksi">
            <button type="button" class="sb-btn" data-bs-toggle="modal" data-bs-target="#modalSandi" title="Ubah kata sandi">
                <i class="bi bi-key"></i><span>Ubah kata sandi</span>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sb-btn keluar" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<main class="container py-4">
    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('isi')
</main>

<footer class="container pb-4 text-center kaki-halaman">
    <div class="garis-ganda"></div>
    SIMON-GU, Kantor Pertanahan Kab. Majalengka
</footer>
{{-- Pop-up ubah kata sandi (semua peran) --}}
<div class="modal fade" id="modalSandi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('akun.sandi') }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ubah kata sandi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kata sandi saat ini</label>
                    <input type="password" name="password_lama" autocomplete="current-password"
                           class="form-control @if ($errors->sandi_sendiri->has('password_lama')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->sandi_sendiri->first('password_lama') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata sandi baru</label>
                    <input type="password" name="password" autocomplete="new-password"
                           class="form-control @if ($errors->sandi_sendiri->has('password')) is-invalid @endif">
                    <div class="invalid-feedback">{{ $errors->sandi_sendiri->first('password') }}</div>
                    <div class="form-text">Minimal 8 karakter.</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Ulangi kata sandi baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success px-4">Simpan kata sandi</button>
            </div>
        </form>
    </div>
</div>

{{-- Sidebar: buka dan tutup di layar kecil --}}
<script>
    (function () {
        var root = document.documentElement;
        var tombol = document.getElementById('btnSidebar');
        var lapis = document.getElementById('lapisSidebar');
        function tutup() { root.classList.remove('sidebar-buka'); }
        if (tombol) tombol.addEventListener('click', function () { root.classList.toggle('sidebar-buka'); });
        if (lapis) lapis.addEventListener('click', tutup);

        /* Tombol panah: perkecil sidebar menjadi deretan ikon, atau perbesar lagi */
        var kecil = document.getElementById('btnKecil');
        function aturKecil(ya, simpan) {
            root.classList.toggle('sidebar-kecil', ya);
            if (kecil) {
                kecil.setAttribute('aria-expanded', ya ? 'false' : 'true');
                kecil.title = ya ? 'Perbesar menu' : 'Perkecil menu';
            }
            if (simpan) { try { localStorage.setItem('simonGuSidebarKecil', ya ? '1' : '0'); } catch (e) {} }
            setTimeout(function () { window.dispatchEvent(new Event('resize')); }, 380);   /* diagram menyesuaikan lebar baru */
        }
        if (kecil) {
            aturKecil(root.classList.contains('sidebar-kecil'), false);
            kecil.addEventListener('click', function () { aturKecil(!root.classList.contains('sidebar-kecil'), true); });
        }
        document.querySelectorAll('#navUtama .menu-link').forEach(function (a) { a.addEventListener('click', tutup); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
    })();
</script>

@php
    $sapaPeran = [
        'admin'    => ['Admin', 'Semua fitur siap Anda kelola.'],
        'ukur'     => ['Petugas Ukur', 'Siap mencatat pengukuran hari ini?'],
        'arsip'    => ['Petugas Arsip', 'Cek GU yang menunggu di-scan dan diarsipkan.'],
        'pimpinan' => ['Pimpinan', 'Ringkasan progres siap Anda pantau.'],
    ][auth()->user()->role] ?? [ucfirst(auth()->user()->role), ''];
@endphp
{{-- Sapaan sesuai peran, hanya tampil sekali setelah berhasil masuk --}}
<div class="sapaan-masuk" id="sapaanMasuk" role="status" aria-live="polite" hidden>
    <strong>Halo, {{ $sapaPeran[0] }}</strong>
    @if ($sapaPeran[1]) <span>{{ $sapaPeran[1] }}</span> @endif
</div>
<script>
(function () {
    try {
        if (!sessionStorage.getItem('simonGuSapa')) return;
        sessionStorage.removeItem('simonGuSapa');
    } catch (e) { return; }
    var el = document.getElementById('sapaanMasuk');
    function tampil() {
        el.hidden = false;
        requestAnimationFrame(function () { requestAnimationFrame(function () { el.classList.add('tampil'); }); });
        setTimeout(function () {
            el.classList.remove('tampil');
            setTimeout(function () { el.hidden = true; }, 600);
        }, 4200);
    }
    if (document.documentElement.classList.contains('memuat')) {
        document.addEventListener('halaman-siap', function () { setTimeout(tampil, 250); }, { once: true });
    } else {
        setTimeout(tampil, 700);
    }
})();
</script>

{{-- Mode layar terbelah: pop-up menjadi drawer yang menempel di kanan, halaman utama menyempit di kiri --}}
<script>
(function () {
    var root = document.documentElement;

    /* Tanpa lapisan gelap dan tanpa penjebak fokus, supaya halaman di sebelah drawer tetap bisa dipakai.
       Dipasang sebelum skrip halaman membuat objek modal. */
    /* Pop-up konfirmasi (tanpa isian, ada tombol Batal dan Ya) tampil kecil di tengah dengan lapisan gelap; pop-up lain menjadi drawer. */
    function konfirmasi(m) {
        if (m.matches('.modal-tengah, .modal-konfirmasi')) return true;
        if (m.matches('[data-drawer], #modalDetail, #modalSandi')) return false;
        var wadah = m.querySelector('.modal-body') || m.querySelector('.modal-content');
        if (!wadah) return false;
        var teks = (wadah.textContent || '').trim();
        var punyaIsian = wadah.querySelector('input:not([type="hidden"]), select, textarea, [contenteditable]');
        /* Teks pertanyaan sering diisi skrip saat tombol diklik, jadi kosong pun boleh; cirinya: tanpa isian dan footer berisi 2 tombol atau lebih */
        return !punyaIsian && teks.length < 400 && m.querySelectorAll('.modal-footer button').length >= 2;
    }
    document.querySelectorAll('.modal').forEach(function (m) {
        if (konfirmasi(m)) {
            m.classList.add('modal-tengah');
        } else {
            m.setAttribute('data-bs-backdrop', 'false');
            m.setAttribute('data-bs-focus', 'false');
        }
    });

    /* Lebar drawer mengikuti ukuran pop-up (sama dengan aturan CSS drawer) */
    function lebarDrawer(modal) {
        var dlg = modal.querySelector('.modal-dialog');
        var w = 480;
        if (dlg && dlg.classList.contains('modal-sm')) w = 380;
        else if (dlg && dlg.classList.contains('modal-xl')) w = 800;
        else if (dlg && dlg.classList.contains('modal-lg')) w = 640;
        return Math.min(w, window.innerWidth);
    }

    document.addEventListener('show.bs.modal', function (e) {
        if (e.target.classList.contains('modal-tengah')) return;   /* konfirmasi di tengah: layar tidak dibelah */
        root.style.setProperty('--lebar-drawer', lebarDrawer(e.target) + 'px');
        root.classList.add('drawer-buka');
    });
    document.addEventListener('hide.bs.modal', function () { root.classList.remove('drawer-buka'); });

    /* Tombol Esc menutup drawer */
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        var m = document.querySelector('.modal.show');
        var inst = m && window.bootstrap && bootstrap.Modal.getInstance(m);
        if (inst) inst.hide();
    });
})();
</script>

@stack('script')
{{-- Bootstrap JS: dimuat hanya jika belum dimuat oleh halaman lain --}}
<script>
    if (!window.bootstrap) {
        document.write('<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"><\/script>');
    }
</script>
{{-- Animasi: GSAP + ScrollTrigger (judul per kata), Motion (kartu dan hover), Lenis (smooth scroll) --}}
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/lenis@1.3.1/dist/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/motion@12.43.0/dist/motion.js"></script>
<script>
(function () {
    var root = document.documentElement;
    var adaGsap = !!(window.gsap && window.ScrollTrigger);
    var adaMotion = !!(window.Motion && Motion.animate);

    /* Halaman yang memakai kerangka (dashboard) memberi tanda "halaman-siap"; animasi judul menunggu tanda itu */
    function siapDulu(fn) {
        if (root.classList.contains('memuat')) document.addEventListener('halaman-siap', fn, { once: true });
        else fn();
    }

    /* Pustaka gagal dimuat (misalnya tanpa internet): tampilkan semua kartu apa adanya */
    if (!adaMotion) root.classList.remove('js-anim');
    /* Pengguna meminta gerakan dikurangi: tanpa animasi */
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { root.classList.remove('js-anim'); return; }

    if (adaGsap) gsap.registerPlugin(ScrollTrigger);

    /* ---------- 1. Lenis: smooth scroll ---------- */
    var lenis = null;
    if (window.Lenis) {
        lenis = new Lenis({ lerp: 0.1, smoothWheel: true, allowNestedScroll: true, prevent: function (n) { return !!(n.closest && n.closest('.modal')); } });
        if (adaGsap) {
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
            gsap.ticker.lagSmoothing(0);
        } else {
            (function raf(t) { lenis.raf(t); requestAnimationFrame(raf); })(0);
        }
        /* Saat pop-up terbuka, smooth scroll halaman dijeda supaya isi pop-up tetap bisa digulir */
        document.addEventListener('show.bs.modal', function (e) {
            if (window.innerWidth < 992 || e.target.classList.contains('modal-tengah')) lenis.stop();   /* layar kecil atau konfirmasi di tengah */
        });
        document.addEventListener('hidden.bs.modal', function () { lenis.start(); });

        /* Gulir halus juga di dalam drawer detail: satu instance Lenis per drawer */
        var lenisDrawer = null, pengamat = null;
        document.addEventListener('shown.bs.modal', function (e) {
            var m = e.target;
            if (m.classList.contains('modal-tengah')) return;
            var badan = m.querySelector('.modal-body');
            if (!badan) return;
            if (lenisDrawer) { lenisDrawer.destroy(); lenisDrawer = null; }
            lenisDrawer = new Lenis({ wrapper: badan, content: badan, lerp: 0.1, smoothWheel: true });
            (function raf(t) { if (!lenisDrawer) return; lenisDrawer.raf(t); requestAnimationFrame(raf); })(0);
            if (window.MutationObserver) {
                pengamat = new MutationObserver(function () { if (lenisDrawer) lenisDrawer.resize(); });
                pengamat.observe(badan, { childList: true, subtree: true });
            }
        });
        document.addEventListener('hidden.bs.modal', function () {
            if (pengamat) { pengamat.disconnect(); pengamat = null; }
            if (lenisDrawer) { lenisDrawer.destroy(); lenisDrawer = null; }
        });
    }

    /* ---------- 2. GSAP + ScrollTrigger: judul muncul per kata saat digulir ---------- */
    function pecahKata(el) {
        var teks = el.textContent.trim();
        if (!teks) return [];
        el.setAttribute('aria-label', teks);
        var daftar = [];
        (function jalan(node) {
            Array.prototype.slice.call(node.childNodes).forEach(function (n) {
                if (n.nodeType === 3) {
                    var frag = document.createDocumentFragment();
                    n.nodeValue.split(/(\s+)/).forEach(function (b) {
                        if (!b) return;
                        if (/^\s+$/.test(b)) { frag.appendChild(document.createTextNode(' ')); return; }
                        var luar = document.createElement('span'), dalam = document.createElement('span');
                        luar.className = 'kata-luar'; luar.setAttribute('aria-hidden', 'true');
                        dalam.className = 'kata'; dalam.textContent = b;
                        luar.appendChild(dalam); frag.appendChild(luar); daftar.push(dalam);
                    });
                    n.parentNode.replaceChild(frag, n);
                } else if (n.nodeType === 1 && n.tagName !== 'SCRIPT') {
                    jalan(n);
                }
            });
        })(el);
        return daftar;
    }

    if (adaGsap) {
        /* Tambahkan class "tanpa-pecah" pada judul yang tidak ingin dianimasikan */
        document.querySelectorAll('main h1, main h2, main h3, main .judul-kata').forEach(function (h) {
            if (h.closest('.modal') || h.classList.contains('tanpa-pecah')) return;
            var kata = pecahKata(h);
            if (!kata.length) return;
            gsap.set(kata, { yPercent: 115, opacity: 0 });
            ScrollTrigger.create({
                trigger: h, start: 'top 92%', once: true,
                onEnter: function () {
                    siapDulu(function () {
                        gsap.to(kata, { yPercent: 0, opacity: 1, duration: 0.75, ease: 'power3.out', stagger: 0.07, delay: 0.1 });
                    });
                }
            });
        });
        window.addEventListener('load', function () { ScrollTrigger.refresh(); });
    }

    /* ---------- 3. Motion: kartu muncul saat terlihat, plus animasi hover dan tekan ---------- */
    if (adaMotion) {
        var animate = Motion.animate, inView = Motion.inView, hover = Motion.hover, press = Motion.press;
        var kartu = Array.prototype.filter.call(
            document.querySelectorAll('main .card, main .alert'),
            function (el) { return !el.closest('.modal'); }
        );

        /* Kartu naik dan memudar masuk, berurutan bila muncul bersamaan */
        var antre = 0, tm;
        if (inView && kartu.length) {
            inView(kartu, function (el) {
                if (el.dataset.muSelesai) return;
                el.dataset.muSelesai = '1';
                var jeda = (antre++) * 0.08;
                clearTimeout(tm); tm = setTimeout(function () { antre = 0; }, 60);
                var a = animate(el, { opacity: [0, 1], y: [28, 0] }, { duration: 0.6, delay: jeda, ease: [0.22, 1, 0.36, 1] });
                (a.finished || a).then(function () { el.style.opacity = '1'; el.style.transform = ''; });
            });
        } else {
            kartu.forEach(function (el) { el.style.opacity = '1'; });
        }

        /* Hover kartu: terangkat sedikit (panel besar seperti tabel dilewati) */
        if (hover) {
            hover(kartu, function (el) {
                if (el.offsetHeight > 260) return;
                animate(el, { y: -6, scale: 1.015 }, { duration: 0.25 });
                return function () { animate(el, { y: 0, scale: 1 }, { duration: 0.3 }); };
            });

            /* Hover tombol di halaman dan pop-up: membesar halus */
            var tombol = document.querySelectorAll('main .btn, .modal .btn');
            hover(tombol, function (el) {
                if (el.disabled || el.classList.contains('disabled')) return;
                animate(el, { scale: 1.05 }, { duration: 0.2 });
                return function () { animate(el, { scale: 1 }, { duration: 0.25 }); };
            });
            if (press) {
                press(tombol, function (el) {
                    if (el.disabled || el.classList.contains('disabled')) return;
                    animate(el, { scale: 0.95 }, { duration: 0.1 });
                    return function () { animate(el, { scale: 1 }, { duration: 0.2 }); };
                });
            }
        }
    }
})();
</script>
{{-- Perapi tampilan: membulatkan kotak bersudut tajam dan menghapus pola/garis hiasan di semua halaman --}}
<script>
(function () {
    var TAG = /^(DIV|SECTION|ARTICLE|HEADER|FOOTER|ASIDE|FIGURE|UL|OL|FORM|FIELDSET|BLOCKQUOTE|PRE|DETAILS)$/;
    var LEWATI = '.row,.container,.container-fluid,.modal,.modal-dialog,.modal-header,.modal-footer,.list-group-item,' +
                 '.accordion-item,.progress,.progress-bar,.spinner-border,.spinner-grow,.placeholder,.kata,.kata-luar,.dropdown-menu';
    function terlihat(c) {
        if (!c || c === 'transparent') return false;
        if (/rgba\(\s*[\d.]+,\s*[\d.]+,\s*[\d.]+,\s*0\s*\)/.test(c)) return false;
        if (/\/\s*0(\.0+)?\s*\)/.test(c)) return false;
        return true;
    }
    function ada(v) { return parseFloat(v) > 0; }

    function rapikan(akar) {
        var daftar = akar.querySelectorAll('*');
        for (var i = 0; i < daftar.length; i++) {
            var el = daftar[i];
            if (!(el instanceof HTMLElement) || el.closest('svg') || el.closest('.tabel-geser') || el.dataset.rapi || !el.offsetWidth) continue;
            el.dataset.rapi = '1';
            var cs = getComputedStyle(el);

            /* Pola garis (gradien) pada latar */
            if (cs.backgroundImage.indexOf('gradient') > -1 && !el.matches('.progress-bar')) {
                el.style.setProperty('background-image', 'none', 'important');
            }

            /* Pola dan garis hiasan pada ::before dan ::after (isi kosong) */
            if (!el.matches('.btn,.dropdown-toggle,.form-check-input,.navbar-toggler,.accordion-button')) {
                ['::before', '::after'].forEach(function (p) {
                    var ps = getComputedStyle(el, p);
                    if (ps.content !== '""' && ps.content !== "''") return;
                    if (ps.backgroundImage.indexOf('gradient') > -1) el.classList.add('tanpa-pola');
                    var tinggi = parseFloat(ps.height);
                    if (tinggi <= 6 && (terlihat(ps.backgroundColor) || ada(ps.borderTopWidth))) el.classList.add('tanpa-garis');
                });
            }

            /* Elemen garis tipis kosong (misalnya garis ganda atau bilah warna) disembunyikan */
            if (el.offsetHeight <= 8 && el.offsetWidth >= 20 && !el.children.length && !el.textContent.trim() &&
                !el.matches(LEWATI) && el.tagName !== 'HR' && el.tagName !== 'CANVAS' && el.tagName !== 'IMG' &&
                ((ada(cs.borderTopWidth) && ada(cs.borderBottomWidth)) || terlihat(cs.backgroundColor))) {
                el.style.setProperty('display', 'none', 'important');
                continue;
            }

            /* Kotak bersudut tajam menjadi tumpul */
            if (TAG.test(el.tagName) && !el.matches(LEWATI) && el.offsetWidth >= 24 && el.offsetHeight >= 24 &&
                cs.borderTopLeftRadius === '0px' && cs.borderTopRightRadius === '0px' &&
                cs.borderBottomLeftRadius === '0px' && cs.borderBottomRightRadius === '0px') {
                var punyaGaris = ada(cs.borderTopWidth) && ada(cs.borderBottomWidth) && ada(cs.borderLeftWidth) && ada(cs.borderRightWidth) &&
                                 cs.borderTopStyle !== 'none';
                var kotak = terlihat(cs.backgroundColor) || cs.boxShadow !== 'none' || punyaGaris;
                if (kotak) {
                    var r = Math.max(8, Math.min(16, Math.round(Math.min(el.offsetWidth, el.offsetHeight) / 4)));
                    el.style.setProperty('border-radius', r + 'px', 'important');
                }
            }
        }
    }

    function jalankan() { var m = document.querySelector('main'); if (m) rapikan(m); }
    jalankan();
    window.addEventListener('load', jalankan);
    document.addEventListener('shown.bs.modal', function (e) { rapikan(e.target); });
})();
</script>
@if ($errors->hasBag('sandi_sendiri'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSandi')).show();
        });
    </script>
@endif
</body>
</html>