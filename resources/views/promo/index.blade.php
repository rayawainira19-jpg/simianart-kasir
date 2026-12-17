@extends('layouts.app')
@section('judul', 'Promo')

@section('isi')
<div class="aksi" style="margin-bottom:.9rem">
    <h1 style="flex:1">Promo</h1>
    <a class="tombol primer" href="{{ route('promo.create') }}"><x-icon name="tambah"/> Promo Baru</a>
</div>

<div class="kartu">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Judul</th><th>Periode</th><th>Status</th><th>Dibuat Oleh</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($promo as $p)
                    <tr>
                        <td>{{ $p->judul }}</td>
                        <td>{{ $p->tanggal_mulai->format('d/m/Y') }} — {{ $p->tanggal_berakhir->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $p->aktif ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>{{ $p->pengguna?->nama }}</td>
                        <td><a class="tombol" href="{{ route('promo.edit', $p) }}"><x-icon name="ubah"/> Ubah</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="peringatan info" style="margin-top:1rem">
    Data promo untuk web promosi. <strong>Mekanisme pengurangan harga otomatis belum ditentukan</strong> — promo tidak
    memengaruhi perhitungan pesanan di tahap ini.
</div>
@endsection
