<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Informasi layanan Simian Art Digital Printing.">
    <title>@yield('judul', 'Simian Art Digital Printing')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('css')
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<header class="site-header">
    <div class="site-wrap site-nav">
        <a href="{{ route('beranda') }}" class="site-brand">
            <img src="{{ asset('img/logo-simianart.png') }}" alt="Logo Simian Art">
            <span>SIMIAN ART <small>DIGITAL PRINTING</small></span>
        </a>
        <nav class="site-links" aria-label="Navigasi utama">
            <a class="{{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
            <a class="{{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a>
            <a class="login" href="{{ route('login') }}">Login</a>
        </nav>
    </div>
</header>
<main>@yield('isi')</main>
<footer class="site-footer"><div class="site-wrap site-footer-inner"><p>&copy; {{ date('Y') }} Simian Art Digital Printing.</p><p>Informasi layanan percetakan.</p></div></footer>
</body>
</html>
