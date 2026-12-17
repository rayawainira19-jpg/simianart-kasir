@extends('layouts.app')
@section('judul', 'Pengaturan Sistem')

@section('isi')
<h1>Pengaturan Sistem</h1>
<p class="petunjuk-halaman">Identitas ini digunakan pada kop invoice dan dokumen terkait.</p>

<div class="kartu form-kotak">
    <form method="POST" action="{{ route('pengaturan.update') }}">
        @csrf
        @method('PUT')
        <div class="form-grup">
            <label for="nama_usaha">Nama usaha *</label>
            <input id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $nilai['nama_usaha']) }}" required maxlength="100">
        </div>
        <div class="form-grup">
            <label for="alamat_usaha">Alamat usaha</label>
            <textarea id="alamat_usaha" name="alamat_usaha" rows="2" maxlength="300">{{ old('alamat_usaha', $nilai['alamat_usaha']) }}</textarea>
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="telepon_usaha">Telepon usaha</label>
                <input id="telepon_usaha" name="telepon_usaha" value="{{ old('telepon_usaha', $nilai['telepon_usaha']) }}" maxlength="30">
            </div>
        </div>
        <div class="form-grup">
            <label for="catatan_invoice">Catatan di invoice</label>
            <input id="catatan_invoice" name="catatan_invoice" value="{{ old('catatan_invoice', $nilai['catatan_invoice']) }}" maxlength="300">
        </div>
        <button type="submit" class="tombol primer">Simpan Pengaturan</button>
    </form>
</div>
@endsection
