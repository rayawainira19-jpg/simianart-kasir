@extends('layouts.app')
@section('judul', 'Laporan Tahunan')

@section('isi')
<h1>Laporan Tahunan</h1>

<form method="GET" class="filter">
    <div class="form-grup">
        <label for="jenis">Jenis laporan</label>
        <select id="jenis" name="jenis" onchange="this.form.submit()">
            <option value="harian">Harian</option>
            <option value="mingguan">Mingguan</option>
            <option value="bulanan">Bulanan</option>
            <option value="tahunan" selected>Tahunan</option>
        </select>
    </div>
    <div class="form-grup">
        <label for="tahun">Tahun</label>
        <input id="tahun" name="tahun" type="number" min="2000" max="2999" value="{{ $tahun }}">
    </div>
    <button class="tombol navy">Tampilkan</button>
    @if (auth()->user()->isOwner())
        <a class="tombol primer" href="{{ route('laporan.excel', ['tahun' => $tahun]) }}">
            Unduh Rekap Excel {{ $tahun }}
        </a>
    @endif
</form>
<p class="petunjuk-halaman">Laporan tahunan tetap tersedia sebagai periode keempat. Rekap Excel berisi 1 sheet ringkasan dan 1 sheet untuk setiap bulan (Januari–Desember {{ $tahun }}), lengkap dengan daftar pembayaran, daftar pesanan, dan total per bulan.</p>

<div class="kpi-grid">
    <div class="kpi navy"><div class="kpi-label">Total Nilai Pesanan (tahun ini)</div><div class="kpi-nilai">{{ format_rp($nilaiPesanan) }}</div></div>
    <div class="kpi"><div class="kpi-label">Uang Benar-benar Masuk</div><div class="kpi-nilai">{{ format_rp($uangMasuk) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Tagihan Belum Dibayar (pesanan tahun ini)</div><div class="kpi-nilai">{{ format_rp($tagihan) }}</div></div>
</div>

<div class="kartu">
    <h2>Pemasukan Per Bulan — {{ $tahun }}</h2>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Bulan</th><th class="angka">Uang Masuk</th></tr></thead>
            <tbody>
                @foreach ($perBulan as $baris)
                    <tr><td>{{ $baris['label'] }}</td><td class="angka">{{ format_rp($baris['nilai']) }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><td>TOTAL</td><td class="angka">{{ format_rp($uangMasuk) }}</td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
