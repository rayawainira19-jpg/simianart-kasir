@extends('layouts.app')
@section('judul', 'Layanan & Harga')

@section('isi')
<div class="aksi" style="margin-bottom:.9rem">
    <h1 style="flex:1">Layanan &amp; Harga</h1>
    <a class="tombol primer" href="{{ route('layanan.create') }}"><x-icon name="tambah"/> Layanan Baru</a>
</div>

<form method="GET" class="filter">
    <div class="form-grup kiri">
        <label for="q">Cari nama layanan</label>
        <input id="q" name="q" value="{{ $q }}">
    </div>
    <button class="tombol navy">Cari</button>
    @if ($q !== '')<a class="tombol" href="{{ route('layanan.index') }}">Reset</a>@endif
</form>

<div class="kartu">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Cara Hitung</th><th class="angka">Harga</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($layanan as $l)
                    <tr>
                        <td>{{ $l->nama }}</td>
                        <td><span class="badge badge-per-m2">{{ ucfirst($l->kategori) }}</span></td>
                        <td><span class="badge {{ badge_status($l->cara_hitung) }}">{{ label_status($l->cara_hitung) }}</span></td>
                        <td class="angka">{{ format_rp($l->harga) }}{{ ' / '.$l->satuan }}</td>
                        <td><span class="badge {{ $l->aktif ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $l->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="aksi">
                                <a class="tombol" href="{{ route('layanan.edit', $l) }}"><x-icon name="ubah"/> Ubah</a>
                                <form method="POST" action="{{ route('layanan.destroy', $l) }}" onsubmit="return confirm('Yakin ingin menghapus layanan ini? Tindakan ini tidak dapat dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol" style="color:#b42318;border-color:#fda29b">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $layanan->links('pagination.sederhana') }}
</div>
@endsection
