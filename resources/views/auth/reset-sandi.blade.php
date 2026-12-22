<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#12382b">
    <title>Buat kata sandi baru | SIMON-GU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bpn.png') }}">
    @include('auth._gaya')
</head>
<body>
<main class="layar">
    <section class="sapa">
        <div class="sapa-isi">
            <img src="{{ asset('images/logo-bpn.png') }}" alt="Logo BPN" class="logo">
            <div>
                <h1>Buat kata sandi baru</h1>
                <p class="deskripsi">Pilih kata sandi yang mudah Anda ingat tetapi sulit ditebak orang lain. Setelah tersimpan, Anda bisa langsung masuk kembali.</p>
                <ul class="tahap" aria-label="Syarat kata sandi">
                    <li>Minimal 8 karakter</li><li>Ulangi sekali lagi</li>
                </ul>
                <p class="instansi">SIMON-GU &middot; Monitoring Gambar Ukur</p>
            </div>
        </div>
    </section>

    <section class="formulir">
        <div class="kartu-form">
            <h2>Kata sandi baru</h2>
            <p class="sub">Untuk akun Admin yang terdaftar dengan email di bawah.</p>

            @if ($errors->has('email'))
                <div class="info bahaya" role="alert">
                    {{ $errors->first('email') }}
                    <a href="{{ route('password.request') }}">Minta tautan baru</a>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" id="formReset" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="bidang">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" readonly>
                </div>
                <div class="bidang">
                    <label for="password">Kata sandi baru</label>
                    <div class="isi">
                        <input id="password" name="password" type="password" autocomplete="new-password" autofocus
                               autocapitalize="none" autocorrect="off" spellcheck="false"
                               @if ($errors->has('password')) class="salah" aria-invalid="true" @endif>
                        <button type="button" class="lihat" id="lihatSandi" aria-pressed="false" aria-controls="password">Tampilkan</button>
                    </div>
                    <p class="galat" role="alert">{{ $errors->first('password') }}</p>
                </div>
                <div class="bidang">
                    <label for="password_confirmation">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                           autocapitalize="none" autocorrect="off" spellcheck="false">
                </div>
                <button type="submit" class="tombol" id="tombolSimpan"><span id="teksSimpan">Simpan kata sandi baru</span></button>
            </form>
            <a class="tautan-kembali" href="{{ route('login') }}">Kembali ke halaman masuk</a>
        </div>
    </section>
</main>

<script>
(function () {
    var pass = document.getElementById('password'), ulang = document.getElementById('password_confirmation');
    var lihat = document.getElementById('lihatSandi'), form = document.getElementById('formReset');
    lihat.addEventListener('click', function () {
        var tampil = pass.type === 'password';
        pass.type = ulang.type = tampil ? 'text' : 'password';
        lihat.textContent = tampil ? 'Sembunyikan' : 'Tampilkan';
        lihat.setAttribute('aria-pressed', tampil ? 'true' : 'false');
        pass.focus();
    });
    form.addEventListener('submit', function () {
        var t = document.getElementById('tombolSimpan');
        document.getElementById('teksSimpan').textContent = 'Menyimpan...';
        setTimeout(function () { t.disabled = true; }, 0);
    });
})();
</script>
</body>
</html>