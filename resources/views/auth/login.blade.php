<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <title>Masuk — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="halaman-login">
<div class="login-kartu">
    <div class="login-merek">
        <img src="{{ asset('img/logo-simianart.png') }}" alt="Simian Art Digital Printing" class="logo-login">
        <p>SISTEM KASIR INTERNAL</p>
    </div>

    @if ($errors->any())
        <div class="peringatan galat"><ul>@foreach ($errors->all() as $galat)<li>{{ $galat }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <div class="form-grup">
            <label for="nama_pengguna">Nama pengguna</label>
            <input id="nama_pengguna" name="nama_pengguna" type="text" value="{{ old('nama_pengguna') }}" required autofocus autocomplete="username">
        </div>
        <div class="form-grup">
            <label for="kata_sandi">Kata sandi</label>
            <input id="kata_sandi" name="kata_sandi" type="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="tombol primer penuh">Masuk</button>
    </form>
</div>
</body>
</html>
