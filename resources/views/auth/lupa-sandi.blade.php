<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#12382b">
    <title>Lupa kata sandi | SIMON-GU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bpn.png') }}">
    @include('auth._gaya')
</head>
<body>
<main class="layar">
    <section class="sapa">
        <div class="sapa-isi">
            <img src="{{ asset('images/logo-bpn.png') }}" alt="Logo BPN" class="logo">
            <div>
                <h1>Lupa kata sandi?</h1>
                <p class="deskripsi">Tenang, hal ini wajar terjadi. Untuk akun Admin, tautan membuat kata sandi baru dikirim ke email yang sudah didaftarkan di halaman Pengguna.</p>
                <ul class="tahap" aria-label="Langkah reset">
                    <li>1. Isi email Admin</li><li>2. Buka email Anda</li><li>3. Buat kata sandi baru</li>
                </ul>
                <p class="instansi">SIMON-GU &middot; Monitoring Gambar Ukur</p>
            </div>
        </div>
    </section>

    <section class="formulir">
        <div class="kartu-form">
            <h2>Reset lewat email</h2>
            <p class="sub">Khusus akun Admin. Petugas dan Pimpinan meminta reset kepada Admin.</p>

            @if (session('terkirim'))
                <div class="info ok" role="status">
                    Jika alamat itu terdaftar pada akun Admin, tautan reset sudah dikirim.
                    Cek kotak masuk dan folder spam. Tautan berlaku {{ config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60) }} menit.
                </div>
                <a class="tombol tombol-tautan" href="{{ route('login') }}">Kembali ke halaman masuk</a>
            @else
                <form method="POST" action="{{ route('password.email') }}" id="formLupa" novalidate>
                    @csrf
                    <div class="bidang">
                        <label for="email">Email Admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autofocus
                               autocomplete="email" autocapitalize="none" autocorrect="off" spellcheck="false"
                               @if ($errors->has('email')) class="salah" aria-invalid="true" @endif>
                        <p class="galat" role="alert">{{ $errors->first('email') }}</p>
                    </div>
                    <button type="submit" class="tombol" id="tombolKirim"><span id="teksKirim">Kirim tautan reset</span></button>
                </form>
                <a class="tautan-kembali" href="{{ route('login') }}">Kembali ke halaman masuk</a>
            @endif
        </div>
    </section>
</main>

<script>
(function () {
    var form = document.getElementById('formLupa');
    if (!form) return;
    form.addEventListener('submit', function () {
        var t = document.getElementById('tombolKirim');
        document.getElementById('teksKirim').textContent = 'Mengirim...';
        setTimeout(function () { t.disabled = true; }, 0);   /* nonaktif setelah formulir terkirim */
    });
})();
</script>
</body>
</html>