@extends('layouts.app')
@section('judul', 'Dashboard Admin')

@section('isi')
<h1>Dashboard Admin</h1>
<p class="petunjuk-halaman">Ringkasan kerja kasir hari ini.</p>

<div class="kpi-grid">
    <div class="kpi navy"><div class="kpi-label">Pesanan Hari Ini</div><div class="kpi-nilai">{{ number_format($pesananHariIni, 0, ',', '.') }}</div></div>
    <div class="kpi"><div class="kpi-label">Baru</div><div class="kpi-nilai">{{ number_format($pesananBaru, 0, ',', '.') }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Desain</div><div class="kpi-nilai">{{ number_format($pesananDesain, 0, ',', '.') }}</div></div>
    <div class="kpi navy"><div class="kpi-label">Cetak</div><div class="kpi-nilai">{{ number_format($pesananCetak, 0, ',', '.') }}</div></div>
    <div class="kpi"><div class="kpi-label">Siap Diambil</div><div class="kpi-nilai">{{ number_format($pesananSiap, 0, ',', '.') }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Selesai</div><div class="kpi-nilai">{{ number_format($pesananSelesai, 0, ',', '.') }}</div></div>
    <div class="kpi"><div class="kpi-label">Tagihan Belum Lunas</div><div class="kpi-nilai">{{ number_format($jumlahTagihan, 0, ',', '.') }} pesanan</div></div>
    <div class="kpi aksen"><div class="kpi-label">Total Sisa Tagihan</div><div class="kpi-nilai">{{ format_rp($totalSisaTagihan) }}</div></div>
</div>

<div class="baris dua">
    <div class="kartu">
        <h2>Transaksi Terakhir</h2>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Waktu</th><th>Pesanan</th><th class="angka">Nominal</th><th>Pencatat</th></tr></thead>
                <tbody>
                    @forelse ($transaksiTerakhir as $trx)
                        <tr>
                            <td>{{ $trx->waktu_bayar->format('d/m H:i') }}</td>
                            <td><a href="{{ route('pesanan.show', $trx->id_pesanan) }}">{{ $trx->pesanan?->kode }}</a></td>
                            <td class="angka">{{ format_rp($trx->nominal) }}</td>
                            <td>{{ $trx->pengguna?->nama }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada pembayaran tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="kartu">
        <h2>Jadwal Pengambilan — 7 Hari Ke Depan</h2>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Waktu Ambil</th><th>Pelanggan</th><th>Kode</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($jadwalAmbil as $p)
                        <tr>
                            <td><x-icon name="jam"/> {{ $p->waktu_ambil->isoFormat('ddd, DD MMM HH:mm') }}</td>
                            <td>{{ $p->pelanggan?->nama }}</td>
                            <td><a href="{{ route('pesanan.show', $p->id) }}">{{ $p->kode }}</a></td>
                            <td><span class="badge {{ badge_status($p->status_pengerjaan) }}">{{ label_status($p->status_pengerjaan) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Tidak ada jadwal pengambilan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
