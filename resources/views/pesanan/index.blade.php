@extends('layouts.app')
@section('judul', 'Pesanan')

@section('isi')
<div class="aksi" style="margin-bottom:.9rem">
    <h1 style="flex:1">Daftar Pesanan</h1>
    <a class="tombol primer" href="{{ route('pesanan.create') }}"><x-icon name="tambah"/> Pesanan Baru</a>
</div>

<form method="GET" class="filter">
    <div class="form-grup kiri">
        <label for="q">Cari kode pesanan atau nama pelanggan</label>
        <input id="q" name="q" value="{{ $q }}">
    </div>
    <div class="form-grup">
        <label for="status_pengerjaan">Status pengerjaan</label>
        <select id="status_pengerjaan" name="status_pengerjaan">
            <option value="">Semua</option>
            @foreach (['baru', 'desain', 'cetak', 'siap', 'selesai', 'batal'] as $s)
                <option value="{{ $s }}" @selected($statusPengerjaan === $s)>{{ label_status($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-grup">
        <label for="status_bayar">Status bayar</label>
        <select id="status_bayar" name="status_bayar">
            <option value="">Semua</option>
            @foreach (['belum', 'dp', 'lunas'] as $s)
                <option value="{{ $s }}" @selected($statusBayar === $s)>{{ label_status($s) }}</option>
            @endforeach
        </select>
    </div>
    <button class="tombol navy">Terapkan</button>
    @if ($q !== '' || $statusPengerjaan !== '' || $statusBayar !== '')<a class="tombol" href="{{ route('pesanan.index') }}">Reset</a>@endif
</form>

<div class="kartu">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Pesan</th><th>Ambil</th><th class="angka">Total</th><th>Pengerjaan</th><th>Bayar</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($pesanan as $p)
                    <tr>
                        <td><strong>{{ $p->kode }}</strong></td>
                        <td>{{ $p->pelanggan?->nama }}</td>
                        <td>{{ $p->waktu_pesan->format('d/m/y') }}</td>
                        <td>{{ $p->waktu_ambil->format('d/m/y H:i') }}</td>
                        <td class="angka">{{ format_rp($p->total) }}</td>
                        <td><span class="badge {{ badge_status($p->status_pengerjaan) }}">{{ label_status($p->status_pengerjaan) }}</span></td>
                        <td><span class="badge {{ badge_status($p->status_bayar) }}">{{ label_status($p->status_bayar) }}</span></td>
                        <td><a class="tombol" href="{{ route('pesanan.show', $p) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8">Tidak ada pesanan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pesanan->links('pagination.sederhana') }}
</div>
@endsection
