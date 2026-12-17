@extends('layouts.app')
@section('judul', $promo->exists ? 'Ubah Promo' : 'Promo Baru')

@section('isi')
<h1>{{ $promo->exists ? 'Ubah Promo' : 'Tambah Promo' }}</h1>

<div class="kartu form-kotak">
    <form method="POST" action="{{ $promo->exists ? route('promo.update', $promo) : route('promo.store') }}">
        @csrf
        @method($promo->exists ? 'PUT' : 'POST')
        <div class="form-grup">
            <label for="judul">Judul *</label>
            <input id="judul" name="judul" value="{{ old('judul', $promo->judul) }}" required maxlength="150">
        </div>
        <div class="form-grup">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="3" maxlength="1000">{{ old('keterangan', $promo->keterangan) }}</textarea>
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="gambar">Nama berkas gambar (path)</label>
                <input id="gambar" name="gambar" value="{{ old('gambar', $promo->gambar) }}" maxlength="255">
            </div>
            <div class="form-grup checkbox-baris" style="margin-top:1.6rem">
                <input id="aktif" name="aktif" type="checkbox" value="1" @checked(old('aktif', $promo->aktif ?? true))>
                <label for="aktif" style="margin:0">Aktif</label>
            </div>
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="tanggal_mulai">Tanggal mulai *</label>
                <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', $promo->tanggal_mulai?->format('Y-m-d')) }}" required>
            </div>
            <div class="form-grup">
                <label for="tanggal_berakhir">Tanggal berakhir *</label>
                <input id="tanggal_berakhir" name="tanggal_berakhir" type="date" value="{{ old('tanggal_berakhir', $promo->tanggal_berakhir?->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="aksi">
            <button type="submit" class="tombol primer">Simpan</button>
            <a class="tombol" href="{{ route('promo.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
