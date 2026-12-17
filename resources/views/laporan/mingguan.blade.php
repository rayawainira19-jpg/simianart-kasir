@extends('layouts.app')
@section('judul', 'Laporan '.ucfirst($jenis))

@section('isi')
<h1>Laporan {{ ucfirst($jenis) }}</h1>

<form method="GET" class="filter">
    <div class="form-grup">
        <label for="jenis">Jenis laporan</label>
        <select id="jenis" name="jenis" onchange="this.form.submit()">
            <option value="harian">Harian</option>
            <option value="mingguan" @selected($jenis === 'mingguan')>Mingguan</option>
            <option value="bulanan" @selected($jenis === 'bulanan')>Bulanan</option>
            @if (auth()->user()->isOwner())<option value="tahunan">Tahunan</option>@endif
        </select>
    </div>
    <div class="form-grup">
        <label for="tanggal">Periode yang berisi tanggal</label>
        <input id="tanggal" name="tanggal" type="date" value="{{ $tanggal->toDateString() }}">
    </div>
    <button class="tombol navy">Tampilkan</button>
</form>

@if (auth()->user()->isOwner())
<form method="GET" action="{{ route('laporan.excel-periode') }}" class="filter" style="margin-top:-.5rem">
    <input type="hidden" name="jenis" value="{{ $jenis }}">
    <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
    <button class="tombol primer" type="submit">Unduh Excel Periode Ini</button>
</form>
@endif

<div class="kpi-grid">
    <div class="kpi navy"><div class="kpi-label">Total Nilai Pesanan ({{ $jenis === 'bulanan' ? 'bulan ini' : 'minggu ini' }})</div><div class="kpi-nilai">{{ format_rp($nilaiPesanan) }}</div></div>
    <div class="kpi"><div class="kpi-label">Uang Benar-benar Masuk</div><div class="kpi-nilai">{{ format_rp($uangMasuk) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Tagihan Belum Dibayar (pesanan {{ $jenis === 'bulanan' ? 'bulan ini' : 'minggu ini' }})</div><div class="kpi-nilai">{{ format_rp($tagihan) }}</div></div>
</div>

<div class="kartu">
    <h2>Pemasukan Per Hari — {{ $awal->isoFormat('DD MMM') }} s.d. {{ $akhir->isoFormat('DD MMM YYYY') }}</h2>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Hari</th><th class="angka">Uang Masuk</th></tr></thead>
            <tbody>
                @foreach ($perHari as $baris)
                    <tr><td>{{ $baris['label'] }}</td><td class="angka">{{ format_rp($baris['nilai']) }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><td>TOTAL</td><td class="angka">{{ format_rp($uangMasuk) }}</td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
