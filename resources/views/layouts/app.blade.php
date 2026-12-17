<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
</head>
<body>
<div class="min-h-screen">
    <input type="checkbox" id="menu-toggle" class="peer sr-only" aria-label="Buka menu">
    <label for="menu-toggle" class="fixed inset-0 z-[35] hidden bg-black/40 peer-checked:block md:peer-checked:hidden" aria-label="Tutup menu"></label>
    <aside class="sidenav fixed inset-y-0 left-0 z-40 flex w-[250px] -translate-x-full flex-col overflow-y-auto border-r border-[var(--garis)] bg-white px-3 py-4 text-[#344054] transition-transform duration-200 peer-checked:translate-x-0 md:w-[232px] md:translate-x-0">
        <div class="sidenav-merek">
            <img src="{{ asset('img/logo-simianart.png') }}" alt="Simian Art Digital Printing" class="logo-sidebar">
        </div>
        <nav class="sidenav-menu">
            <a href="{{ route('dashboard') }}" @class(['aktif' => request()->routeIs('dashboard')])>
                <x-icon name="dashboard"/> Dashboard
            </a>
            <a href="{{ route('pesanan.index') }}" @class(['aktif' => request()->routeIs('pesanan.*', 'invoice.show')])>
                <x-icon name="pesanan"/> Pesanan
            </a>
            <a href="{{ route('tagihan.index') }}" @class(['aktif' => request()->routeIs('tagihan.index')])>
                <x-icon name="tagihan"/> Tagihan
            </a>
            <a href="{{ route('pelanggan.index') }}" @class(['aktif' => request()->routeIs('pelanggan.*')])>
                <x-icon name="pelanggan"/> Pelanggan
            </a>
            @if (auth()->user()->isOwner())
                <a href="{{ route('layanan.index') }}" @class(['aktif' => request()->routeIs('layanan.*')])>
                    <x-icon name="layanan"/> Layanan &amp; Harga
                </a>
                <a href="{{ route('promo.index') }}" @class(['aktif' => request()->routeIs('promo.*')])>
                    <x-icon name="promo"/> Promo
                </a>
                <a href="{{ route('pengeluaran.index') }}" @class(['aktif' => request()->routeIs('pengeluaran.*')])>
                    <x-icon name="laporan"/> Pengeluaran
                </a>
                <a href="{{ route('laporan.index') }}" @class(['aktif' => request()->routeIs('laporan.index')])>
                    <x-icon name="laporan"/> Laporan
                </a>
                <a href="{{ route('pengguna.index') }}" @class(['aktif' => request()->routeIs('pengguna.*')])>
                    <x-icon name="pengguna"/> Akun Pengguna
                </a>
                <a href="{{ route('pengaturan.edit') }}" @class(['aktif' => request()->routeIs('pengaturan.edit')])>
                    <x-icon name="pengaturan"/> Pengaturan
                </a>
            @else
                <a href="{{ route('laporan.index') }}" @class(['aktif' => request()->routeIs('laporan.index')])>
                    <x-icon name="laporan"/> Laporan Harian
                </a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="sidenav-keluar">
            @csrf
            <button type="submit" class="tombol-keluar"><x-icon name="keluar"/> Keluar</button>
        </form>
    </aside>

    <div class="utama flex min-h-screen min-w-0 flex-col md:ml-[232px]">
        <header class="topbar sticky top-0 z-30 flex items-center gap-2.5 border-b border-[var(--garis)] bg-white px-3 py-2.5 md:gap-4 md:px-5">
            <label for="menu-toggle" class="cursor-pointer px-1.5 py-1 text-xl text-[var(--navy)] md:hidden" aria-label="Menu">&#9776;</label>
            <div class="topbar-judul">@yield('judul', 'Dashboard')</div>
            <div class="topbar-pengguna">
                <span class="topbar-nama hidden sm:inline">{{ auth()->user()->nama }}</span>
                <span class="badge badge-peran">{{ strtoupper(auth()->user()->peran) }}</span>
            </div>
        </header>

        <main class="konten w-full flex-1 px-3 py-4 md:px-5 md:py-5 lg:px-8 lg:py-6">
            @if (session('sukses'))
                <div class="peringatan sukses"><x-icon name="lunas"/> {{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="peringatan galat">{{ session('galat') }}</div>
            @endif
            @if ($errors->any())
                <div class="peringatan galat">
                    <strong>Periksa kembali isian berikut:</strong>
                    <ul>@foreach ($errors->all() as $galat)<li>{{ $galat }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('isi')
        </main>
    </div>
</div>
@stack('skrip')
    <script src="{{ asset('js/rupiah.js') }}"></script>
</body>
</html>
