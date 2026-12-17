@extends('layouts.app')
@section('judul', 'Laporan Pemasukan')

@section('isi')
<h1>Laporan {{ ucfirst($jenis) }}</h1>

<form method="GET" class="filter">
    <div class="form-grup">
        <label for="jenis">Jenis laporan</label>
        <select id="jenis" name="jenis" onchange="this.form.submit()">
            <option value="harian" @selected($jenis === 'harian')>Harian</option>
            <option value="mingguan" @selected($jenis === 'mingguan')>Mingguan</option>
            <option value="bulanan" @selected($jenis === 'bulanan')>Bulanan</option>
            @if (auth()->user()->isOwner())
                <option value="tahunan">Tahunan</option>
            @endif
        </select>
    </div>
    <div class="form-grup">
        <label for="tanggal">Tanggal</label>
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
    <div class="kpi navy"><div class="kpi-label">Total Nilai Pesanan (tanggal ini)</div><div class="kpi-nilai">{{ format_rp($nilaiPesanan) }}</div></div>
    <div class="kpi"><div class="kpi-label">Uang Benar-benar Masuk</div><div class="kpi-nilai">{{ format_rp($uangMasuk) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Tagihan Belum Dibayar (pesanan tanggal ini)</div><div class="kpi-nilai">{{ format_rp($tagihan) }}</div></div>
</div>

<div class="kartu">
    <h2>Rincian Pembayaran — {{ $tanggal->isoFormat('dddd, DD MMMM YYYY') }}</h2>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Waktu</th><th>Kode</th><th>Pelanggan</th><th>Metode</th><th class="angka">Nominal</th><th>Pencatat</th></tr></thead>
            <tbody>
                @forelse ($rincianTransaksi as $trx)
                    <tr>
                        <td>{{ $trx->waktu_bayar->format('H:i') }}</td>
                        <td>{{ $trx->pesanan?->kode }}</td>
                        <td>{{ $trx->pesanan?->pelanggan?->nama }}</td>
                        <td>{{ ucfirst($trx->metode) }}</td>
                        <td class="angka">{{ format_rp($trx->nominal) }}</td>
                        <td>{{ $trx->pengguna?->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Tidak ada pembayaran pada tanggal ini.</td></tr>
                @endforelse
            </tbody>
            @if ($rincianTransaksi->isNotEmpty())
                <tfoot><tr><td colspan="4" class="angka">TOTAL UANG MASUK</td><td class="angka">{{ format_rp($uangMasuk) }}</td><td></td></tr></tfoot>
            @endif
        </table>
    </div>
</div>

<p class="petunjuk-halaman" style="margin-top:1rem">
    Pemasukan dihitung dari tabel pembayaran berdasarkan <strong>waktu_bayar</strong>. Pesanan yang baru dibayar DP
    <strong>tidak</strong> dihitung sebagai pemasukan penuh — hanya nominal yang benar-benar diterima.
</p>
@endsection
