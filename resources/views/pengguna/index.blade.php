@extends('layouts.app')
@section('judul', 'Akun Pengguna')

@section('isi')
<div class="aksi" style="margin-bottom:.9rem">
    <h1 style="flex:1">Akun Pengguna</h1>
    <a class="tombol primer" href="{{ route('pengguna.create') }}"><x-icon name="tambah"/> Akun Baru</a>
</div>

<div class="kartu">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Nama Pengguna</th><th>Peran</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($pengguna as $u)
                    <tr>
                        <td>{{ $u->nama }}</td>
                        <td>{{ $u->nama_pengguna }}</td>
                        <td><span class="badge badge-peran">{{ strtoupper($u->peran) }}</span></td>
                        <td><span class="badge {{ $u->aktif ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>{{ $u->dibuat_pada?->format('d/m/Y') ?? '-' }}</td>
                        <td><a class="tombol" href="{{ route('pengguna.edit', $u) }}"><x-icon name="ubah"/> Ubah</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="peringatan info" style="margin-top:1rem">
    Akun dinonaktifkan <strong>tidak dapat login</strong> tetapi data transaksinya tetap tersimpan (kolom aktif, bukan penghapusan).
</div>
@endsection
