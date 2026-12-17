@extends('layouts.public')
@section('judul', 'Beranda — Simian Art Digital Printing')
@section('isi')
<section class="site-hero">
    <div class="site-wrap site-hero-grid">
        <div>
            <p class="site-kicker">Solusi kebutuhan percetakan</p>
            <h1 class="">{{ $namaUsaha }}</h1>
            <p class="">Membantu kebutuhan cetak untuk promosi, identitas, usaha, dan dokumen melalui layanan percetakan Simian Art.</p>
            <div class="site-actions">
                <a href="{{ route('profil') }}" class="site-btn cyan">Kenali usaha kami</a>
                <a href="{{ route('login') }}" class="site-btn outline">Login sistem kasir</a>
            </div>
        </div>
        <div class="site-hero-logo">
            <img src="{{ asset('img/logo-simianart.png') }}" alt="Identitas Simian Art Digital Printing" class="">
            <p class="">CYAN · ORANGE · BLACK</p>
        </div>
    </div>
</section>
<section class="site-wrap site-section">
    <div class="max-w-2xl">
        <p class="site-kicker">Layanan</p>
        <h2 class="">Kebutuhan cetak dalam satu tempat</h2>
        <p class="site-muted">Berikut kelompok layanan yang tersedia. Detail produk dan harga dapat dikonfirmasi langsung kepada pihak Simian Art.</p>
    </div>
    <div class="site-grid">
        @foreach ($layanan as $item)
            <article class="site-card">
                <div class=""></div>
                <h3 class="text-lg font-bold text-slate-900">{{ $item['nama'] }}</h3>
                <p class="">{{ $item['deskripsi'] }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
