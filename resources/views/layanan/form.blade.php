@extends('layouts.app')
@section('judul', $layanan->exists ? 'Ubah Layanan' : 'Layanan Baru')

@section('isi')
<h1>{{ $layanan->exists ? 'Ubah Layanan: '.$layanan->nama : 'Tambah Layanan' }}</h1>

<div class="kartu form-kotak">
    <form method="POST" action="{{ $layanan->exists ? route('layanan.update', $layanan) : route('layanan.store') }}">
        @csrf
        @method($layanan->exists ? 'PUT' : 'POST')
        <div class="form-grup">
            <label for="nama">Nama layanan *</label>
            <input id="nama" name="nama" value="{{ old('nama', $layanan->nama) }}" required maxlength="100" aria-invalid="@error('nama') true @else false @enderror">
            @error('nama')<p class="teks-galat" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="kategori">Kategori *</label>
                <select id="kategori" name="kategori" required>
                    @foreach (\App\Models\Layanan::KATEGORI as $opsi)
                        <option value="{{ $opsi }}" @selected(old('kategori', $layanan->kategori ?? 'baliho') === $opsi)>{{ ucfirst($opsi) }}</option>
                    @endforeach
                </select>
                <p class="petunjuk">Pilih “Lainnya” untuk ID card, undangan, neon box, dan sejenisnya.</p>
                @error('kategori')<p class="teks-galat" role="alert">{{ $message }}</p>@enderror
            </div>
            <div class="form-grup">
                <label for="cara_hitung">Cara hitung *</label>
                <select id="cara_hitung" name="cara_hitung" required>
                    <option value="per_m2" @selected(old('cara_hitung', $layanan->cara_hitung ?? 'per_m2') === 'per_m2')>Per m² (ukuran wajib)</option>
                    <option value="tetap" @selected(old('cara_hitung', $layanan->cara_hitung ?? '') === 'tetap')>Harga tetap per satuan</option>
                </select>
                @error('cara_hitung')<p class="teks-galat" role="alert">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="form-grup">
            <label for="satuan">Satuan harga *</label>
            <select id="satuan" name="satuan" required>
                @foreach (\App\Models\Layanan::SATUAN as $s)
                    <option value="{{ $s }}" @selected(old('satuan', $layanan->satuan ?? 'pcs') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <p class="petunjuk">Layanan per m² otomatis memakai satuan m².</p>
            @error('satuan')<p class="teks-galat" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="form-grup">
            <label for="harga">Harga (Rp) *</label>
            <input id="harga" name="harga" type="text" class="input-rupiah" inputmode="decimal" autocomplete="off" value="{{ old('harga', $layanan->harga) }}" required aria-invalid="@error('harga') true @else false @enderror">
            @error('harga')<p class="teks-galat" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="form-grup checkbox-baris">
            <input id="aktif" name="aktif" type="checkbox" value="1" @checked(old('aktif', $layanan->aktif ?? true))>
            <label for="aktif" style="margin:0">Layanan aktif (tampil saat input pesanan)</label>
        </div>
        <div class="aksi">
            <button type="submit" class="tombol primer">Simpan</button>
            <a class="tombol" href="{{ route('layanan.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
