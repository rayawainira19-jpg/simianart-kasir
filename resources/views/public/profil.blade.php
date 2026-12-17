@extends('layouts.public')
@section('judul', 'Profil — Simian Art Digital Printing')
@section('isi')
<section class="site-page-hero">
    <div class="site-wrap">
        <p class="site-kicker">Profil usaha</p>
        <h1 class="">{{ $namaUsaha }}</h1>
        <p class="">Simian Art Digital Printing merupakan usaha yang menyediakan layanan percetakan untuk berbagai kebutuhan promosi, identitas, dan dokumen.</p>
    </div>
</section>
<section class="site-wrap site-columns">
    <div>
        <h2 class="">Tentang Simian Art</h2>
        <p class="site-muted">Kami melayani kebutuhan cetak seperti baliho dan banner, stiker dan decal, stempel dan nisan, serta cetak dokumen. Jenis pekerjaan, ukuran, bahan, dan harga disesuaikan dengan kebutuhan serta konfirmasi pemesanan.</p>
        <h2 class="mt-10 ">Kelompok layanan</h2>
        <ul class="site-list">
            @foreach (['Baliho & Banner', 'Stiker & Decal', 'Stempel & Nisan', 'Cetak Dokumen'] as $item)
                <li class="">{{ $item }}</li>
            @endforeach
        </ul>
    </div>
    <aside class="site-info">
        <h2 class="">Informasi usaha</h2>
        <dl class="">
            <div><dt class="font-semibold text-slate-500">Alamat</dt><dd class="">{{ $alamat ?: 'Silakan hubungi pihak Simian Art untuk informasi alamat.' }}</dd></div>
            <div><dt class="font-semibold text-slate-500">Telepon / WhatsApp</dt><dd class="">{{ $telepon ?: 'Nomor kontak belum dicantumkan.' }}</dd></div>
            <div><dt class="font-semibold text-slate-500">Jam layanan</dt><dd class="">Informasi jam operasional dapat dikonfirmasi kepada pihak usaha.</dd></div>
        </dl>
    </aside>
</section>
@endsection
