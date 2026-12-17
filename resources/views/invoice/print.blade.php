<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $nomorInvoice }} — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="halaman-invoice">
<div class="tombol-cetak" style="max-width:720px;margin:1rem auto;padding:1rem;background:#fff;border:1px solid #ddd">
    <form method="POST" action="{{ route('invoice.petugas', $pesanan) }}">
        @csrf
        <div class="baris dua">
            <div class="form-grup">
                <label for="id_petugas_invoice">Petugas pelayanan/produksi *</label>
                <select id="id_petugas_invoice" name="id_petugas_invoice" required>
                    <option value="">Pilih petugas</option>
                    @foreach ($daftarPegawai as $pegawai)
                        <option value="{{ $pegawai->id }}" @selected(old('id_petugas_invoice', $pesanan->id_petugas_invoice) == $pegawai->id)>{{ $pegawai->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-grup">
                <label for="id_desainer">Desainer (opsional)</label>
                <select id="id_desainer" name="id_desainer">
                    <option value="">Tidak ada / pelanggan membawa desain</option>
                    @foreach ($daftarPegawai as $pegawai)
                        <option value="{{ $pegawai->id }}" @selected(old('id_desainer', $pesanan->id_desainer) == $pegawai->id)>{{ $pegawai->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="tombol primer" type="submit">Simpan Nama Petugas</button>
    </form>
</div>
<div class="invoice-kertas">
    <div class="invoice-kepala">
        <img src="{{ asset('img/logo-simianart.png') }}" alt="Simian Art" class="logo-invoice">
        <div class="invoice-identitas">
            <h1>{{ $usaha['nama'] }}</h1>
            <p>{{ $usaha['alamat'] ?? 'Alamat belum diatur (Owner dapat mengisi di menu Pengaturan)' }}</p>
            <p>Telp: {{ $usaha['telepon'] ?? '-' }}</p>
        </div>
        <div class="invoice-meta">
            <strong>INVOICE</strong><br>
            Nomor: {{ $nomorInvoice }}<br>
            Kode pesanan: {{ $pesanan->kode }}<br>
            Dicetak: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="invoice-ket">
        <div><span>Nama Pelanggan</span><strong>{{ $pesanan->pelanggan?->nama }}</strong></div>
        <div><span>Telepon</span>{{ $pesanan->pelanggan?->no_telepon ?? '-' }}</div>
        <div><span>Tanggal Pesan</span>{{ $pesanan->waktu_pesan->format('d/m/Y') }}</div>
        <div><span>Waktu Ambil</span>{{ $pesanan->waktu_ambil->format('d/m/Y') }}</div>
    </div>

    <div class="tabel-wadah">
    <table class="tabel">
        <thead><tr><th>Layanan</th><th>Ukuran</th><th class="angka">Jumlah</th><th class="angka">Harga</th><th class="angka">Desain</th><th class="angka">Subtotal</th></tr></thead>
        <tbody>
            @foreach ($pesanan->rincian as $r)
                <tr>
                    <td>{{ $r->layanan?->nama }}@if ($r->keterangan)<br><small>{{ $r->keterangan }}</small>@endif</td>
                    <td>{{ $r->panjang_m !== null ? $r->panjang_m.' × '.$r->lebar_m.' m' : '-' }}</td>
                    <td class="angka">{{ $r->jumlah }}</td>
                    <td class="angka">{{ format_rp($r->harga_satuan) }}</td>
                    <td class="angka">{{ format_rp($r->biaya_desain) }}</td>
                    <td class="angka">{{ format_rp($r->subtotal) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="5" class="angka">Total Pesanan</td><td class="angka">{{ format_rp($pesanan->total) }}</td></tr>
        </tfoot>
    </table>
    </div>

    <div style="margin-top:1.2rem">
        <h2 style="font-size:1rem">Riwayat Pembayaran</h2>
        <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Waktu</th><th class="angka">Nominal</th><th>Metode</th><th>Pencatat</th></tr></thead>
            <tbody>
                @forelse ($pesanan->pembayaran as $b)
                    <tr>
                        <td>{{ $b->waktu_bayar->format('d/m/Y H:i') }}</td>
                        <td class="angka">{{ format_rp($b->nominal) }}</td>
                        <td>{{ ucfirst($b->metode) }}</td>
                        <td>{{ $b->pengguna?->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="angka">Sudah dibayar: {{ format_rp($sudahDibayar) }}</td></tr>
                <tr><td colspan="4" class="angka">Sisa tagihan: {{ format_rp($sisa) }}</td></tr>
            </tfoot>
        </table>
        </div>
    </div>

    <p style="margin:1rem 0 0">
        Status pembayaran:
        <span class="badge {{ badge_status($pesanan->status_bayar) }}">{{ label_status($pesanan->status_bayar) }}</span>
    </p>

    <div class="invoice-tanda">
        <span>Petugas pelayanan/produksi: {{ $pesanan->petugasInvoice?->nama ?? '-' }}</span>
        <span>Desainer: {{ $pesanan->desainer?->nama ?? '-' }}</span>
        <span>{{ $usaha['catatan'] }}</span>
    </div>
</div>

<div class="tombol-cetak" style="text-align:center;margin:1rem auto 2rem;max-width:720px">
    <button class="tombol primer" onclick="window.print()">Cetak Invoice</button>
    <a class="tombol" href="{{ route('pesanan.show', $pesanan) }}">Kembali ke Detail</a>
</div>
</body>
</html>
