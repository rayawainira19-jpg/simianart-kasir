@extends('layouts.app')
@section('judul', 'Detail Pesanan '.$pesanan->kode)

@section('isi')
<div class="aksi" style="margin-bottom:.9rem">
    <h1 style="flex:1">Pesanan <span style="color:var(--oranye)">{{ $pesanan->kode }}</span></h1>
    <a class="tombol navy" href="{{ route('invoice.show', $pesanan) }}" target="_blank"><x-icon name="invoice"/> Invoice</a>
    <a class="tombol" href="{{ route('pesanan.index') }}">Kembali</a>
</div>

<div class="kartu">
    <div class="baris dua">
        <div>
            <h2>Informasi Pesanan</h2>
            <p style="margin:.2rem 0"><strong>Pelanggan:</strong> {{ $pesanan->pelanggan?->nama }} ({{ ucfirst($pesanan->pelanggan?->jenis ?? '-') }})</p>
            <p style="margin:.2rem 0"><strong>Telepon:</strong> {{ $pesanan->pelanggan?->no_telepon ?? '-' }}</p>
            <p style="margin:.2rem 0"><strong>Waktu pesan:</strong> {{ $pesanan->waktu_pesan->format('d/m/Y H:i') }}</p>
            <p style="margin:.2rem 0"><strong>Waktu ambil:</strong> {{ $pesanan->waktu_ambil->format('d/m/Y H:i') }}</p>
            <p style="margin:.2rem 0"><strong>Dicatat oleh:</strong> {{ $pesanan->pengguna?->nama }}</p>
            @if ($pesanan->catatan)<p style="margin:.2rem 0"><strong>Catatan:</strong> {{ $pesanan->catatan }}</p>@endif
        </div>
        <div>
            <h2>Status Pembayaran</h2>
            <p style="font-size:1.05rem;margin:.2rem 0">
                <span class="badge {{ badge_status($pesanan->status_bayar) }}">{{ label_status($pesanan->status_bayar) }}</span>
                <span class="badge {{ badge_status($pesanan->status_pengerjaan) }}">{{ label_status($pesanan->status_pengerjaan) }}</span>
            </p>
            <p style="margin:.2rem 0"><strong>Total:</strong> {{ format_rp($pesanan->total) }}</p>
            <p style="margin:.2rem 0"><strong>Sudah dibayar:</strong> {{ format_rp($sudahDibayar) }}</p>
            <p style="margin:.2rem 0"><strong>Sisa tagihan:</strong> {{ format_rp($sisa) }}</p>
        </div>
    </div>
</div>

<div class="kartu">
    <h2>Rincian Layanan</h2>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Layanan</th><th>Ukuran</th><th class="angka">Jumlah</th><th class="angka">Harga Satuan</th><th class="angka">Biaya Desain</th><th class="angka">Revisi</th><th class="angka">Subtotal</th></tr></thead>
            <tbody>
                @foreach ($pesanan->rincian as $r)
                    <tr>
                        <td>{{ $r->layanan?->nama }}@if ($r->keterangan)<br><small style="color:var(--teks-2)">{{ $r->keterangan }}</small>@endif</td>
                        <td>{{ $r->panjang_m !== null ? $r->panjang_m.' m × '.$r->lebar_m.' m' : '-' }}</td>
                        <td class="angka">{{ $r->jumlah }} {{ $r->layanan->cara_hitung === 'tetap' ? $r->layanan->satuan : '' }}</td>
                        <td class="angka">{{ format_rp($r->harga_satuan) }}</td>
                        <td class="angka">{{ format_rp($r->biaya_desain) }}</td>
                        <td class="angka">{{ $r->jumlah_revisi }}×</td>
                        <td class="angka"><strong>{{ format_rp($r->subtotal) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr><td colspan="6" class="angka">TOTAL</td><td class="angka">{{ format_rp($pesanan->total) }}</td></tr></tfoot>
        </table>
    </div>
</div>

<div class="baris dua" style="margin-top:1rem">
    <div class="kartu">
        <h2>Status Pengerjaan</h2>
        <form method="POST" action="{{ route('pesanan.status', $pesanan) }}" class="aksi">
            @csrf
            @method('PATCH')
            <div class="form-grup" style="flex:1">
                <select name="status_pengerjaan">
                    @foreach (['baru', 'desain', 'cetak', 'siap', 'selesai', 'batal'] as $s)
                        <option value="{{ $s }}" @selected($pesanan->status_pengerjaan === $s)>{{ label_status($s) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="tombol primer">Perbarui Status</button>
        </form>
    </div>

    @if ($sisa > 0 && $pesanan->status_pengerjaan !== 'batal')
        <div class="kartu">
            <h2>Catat Pembayaran</h2>
            <p class="petunjuk-halaman">Sisa tagihan: <strong>{{ format_rp($sisa) }}</strong>
                @if (! $pesanan->pelanggan?->pelanggan_terpercaya && $sudahDibayar <= 0)
                    — pelanggan non-terpercaya: DP pertama minimal {{ format_rp($pesanan->total * 0.5) }} (50%).
                @endif
            </p>
            <form method="POST" action="{{ route('pembayaran.simpan', $pesanan) }}">
                @csrf
                <div class="baris tiga">
                    <div class="form-grup">
                        <label for="nominal">Nominal (Rp) *</label>
                        <input id="nominal" name="nominal" type="text" class="input-rupiah" inputmode="numeric" autocomplete="off" required>
                    </div>
                    <div class="form-grup">
                        <label for="metode">Metode *</label>
                        <select id="metode" name="metode" required>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="catatan-bayar">Catatan</label>
                        <input id="catatan-bayar" name="catatan" maxlength="255" placeholder="mis. DP via BCA">
                    </div>
                </div>
                <button class="tombol primer"><x-icon name="bayar"/> Simpan Pembayaran</button>
            </form>
        </div>
    @endif
</div>

<div class="kartu" style="margin-top:1rem">
    <h2>Riwayat Pembayaran</h2>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Waktu</th><th class="angka">Nominal</th><th>Metode</th><th>Pencatat</th><th>Catatan</th></tr></thead>
            <tbody>
                @forelse ($pesanan->pembayaran as $b)
                    <tr>
                        <td>{{ $b->waktu_bayar->format('d/m/Y H:i') }}</td>
                        <td class="angka">{{ format_rp($b->nominal) }}</td>
                        <td>{{ ucfirst($b->metode) }}</td>
                        <td>{{ $b->pengguna?->nama }}</td>
                        <td>{{ $b->catatan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="petunjuk-halaman">Riwayat pembayaran bersifat permanen dan tidak dapat dihapus oleh siapa pun.</p>
</div>
@endsection
