@extends('layouts.app')
@section('judul', 'Dashboard Owner')

@section('isi')
<h1>Dashboard Owner</h1>
<p class="petunjuk-halaman">Ringkasan seluruh operasional — semua angka bersumber langsung dari database.</p>

<div class="kpi-grid">
    <div class="kpi navy"><div class="kpi-label">Total Pesanan</div><div class="kpi-nilai">{{ number_format($totalPesanan, 0, ',', '.') }}</div></div>
    <div class="kpi"><div class="kpi-label">Pesanan Baru</div><div class="kpi-nilai">{{ number_format($pesananBaru, 0, ',', '.') }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Dalam Proses (Desain + Cetak)</div><div class="kpi-nilai">{{ number_format($pesananProses, 0, ',', '.') }}</div></div>
    <div class="kpi navy"><div class="kpi-label">Siap Diambil</div><div class="kpi-nilai">{{ number_format($pesananSiap, 0, ',', '.') }}</div></div>
    <div class="kpi"><div class="kpi-label">Pemasukan Hari Ini</div><div class="kpi-nilai">{{ format_rp($pemasukanHariIni) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Pemasukan Bulan Ini</div><div class="kpi-nilai">{{ format_rp($pemasukanBulanIni) }}</div></div>
    <div class="kpi"><div class="kpi-label">Pengeluaran Hari Ini</div><div class="kpi-nilai">{{ format_rp($pengeluaranHariIni) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Pengeluaran Bulan Ini</div><div class="kpi-nilai">{{ format_rp($pengeluaranBulanIni) }}</div></div>
    <div class="kpi navy"><div class="kpi-label">Saldo Kas</div><div class="kpi-nilai">{{ format_rp($saldoKas) }}</div></div>
    <div class="kpi navy"><div class="kpi-label">Saldo Rekening</div><div class="kpi-nilai">{{ format_rp($saldoRekening) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Total Saldo Tersedia</div><div class="kpi-nilai">{{ format_rp($saldoTersedia) }}</div></div>
    <div class="kpi"><div class="kpi-label">Tagihan Belum Lunas</div><div class="kpi-nilai">{{ number_format($jumlahTagihan, 0, ',', '.') }} pesanan</div></div>
    <div class="kpi aksen"><div class="kpi-label">Total Piutang</div><div class="kpi-nilai">{{ format_rp($piutang) }}</div></div>
</div>

<div class="kartu">
    <h2>Grafik Pemasukan — 14 Hari Terakhir</h2>
    <div class="grafik">
        @foreach ($grafik as $batang)
            <div class="grafik-batang" title="{{ $batang['tanggal'] }}: {{ format_rp($batang['nilai']) }}">
                <span class="grafik-nilai">{{ $batang['nilai'] > 0 ? number_format($batang['nilai'] / 1000, 0) : '' }}</span>
                <div class="isi" style="height: {{ max(2, round($batang['nilai'] / $grafikMaks * 110)) }}px"></div>
                <span class="grafik-label">{{ $batang['tanggal'] }}</span>
            </div>
        @endforeach
    </div>
    <p class="petunjuk-halaman">Angka kecil di atas batang = ribuan rupiah.</p>
</div>

<div class="baris dua" style="margin-top:1rem">
    <div class="kartu">
        <h2>Riwayat Transaksi Pembayaran Terbaru</h2>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Waktu</th><th>Pesanan</th><th>Metode</th><th class="angka">Nominal</th><th>Pencatat</th></tr></thead>
                <tbody>
                    @forelse ($transaksiTerakhir as $trx)
                        <tr>
                            <td>{{ $trx->waktu_bayar->format('d/m H:i') }}</td>
                            <td><a href="{{ route('pesanan.show', $trx->id_pesanan) }}">{{ $trx->pesanan?->kode }}</a></td>
                            <td>{{ ucfirst($trx->metode) }}</td>
                            <td class="angka">{{ format_rp($trx->nominal) }}</td>
                            <td>{{ $trx->pengguna?->nama }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada pembayaran tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="kartu">
        <h2>Layanan Aktif dan Harga</h2>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Layanan</th><th>Kategori</th><th>Cara Hitung</th><th class="angka">Harga</th></tr></thead>
                <tbody>
                    @forelse ($layananAktif as $l)
                        <tr>
                            <td>{{ $l->nama }}</td>
                            <td><span class="badge badge-per-m2">{{ ucfirst($l->kategori) }}</span></td>
                            <td><span class="badge {{ badge_status($l->cara_hitung) }}">{{ label_status($l->cara_hitung) }}</span></td>
                            <td class="angka">{{ format_rp($l->harga) }}{{ ' / '.$l->satuan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada layanan aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
