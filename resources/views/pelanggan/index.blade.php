@extends('layouts.app')
@section('judul', 'Pelanggan')

@section('isi')
<div class="aksi" style="margin-bottom:.9rem">
    <h1 style="flex:1">Data Pelanggan</h1>
    <a class="tombol primer" href="{{ route('pelanggan.create') }}"><x-icon name="tambah"/> Pelanggan Baru</a>
</div>

<form method="GET" class="filter">
    <div class="form-grup kiri">
        <label for="q">Cari nama atau nomor telepon</label>
        <input id="q" name="q" value="{{ $q }}" placeholder="mis. Toko Maju / 0812...">
    </div>
    <button class="tombol navy">Cari</button>
    @if ($q !== '')<a class="tombol" href="{{ route('pelanggan.index') }}">Reset</a>@endif
</form>

<div class="kartu">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Telepon</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($pelanggan as $p)
                    <tr>
                        <td>{{ $p->nama }}@if ($p->pelanggan_terpercaya) <span class="badge badge-lunas">TERPERCAYA</span>@endif</td>
                        <td>{{ $p->no_telepon ?? '-' }}</td>
                        <td>{{ ucfirst($p->jenis) }}</td>
                        <td>{{ $p->pelanggan_terpercaya ? 'Bebas DP (ketentuan Owner)' : 'DP min. 50% saat pesan' }}</td>
                        <td><a class="tombol" href="{{ route('pelanggan.edit', $p) }}"><x-icon name="ubah"/> Ubah</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Tidak ada pelanggan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pelanggan->links('pagination.sederhana') }}
</div>
@endsection
