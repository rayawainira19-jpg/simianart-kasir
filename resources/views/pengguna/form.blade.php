@extends('layouts.app')
@section('judul', $target->exists ? 'Ubah Akun' : 'Akun Baru')

@section('isi')
<h1>{{ $target->exists ? 'Ubah Akun: '.$target->nama : 'Buat Akun Pengguna' }}</h1>

<div class="kartu form-kotak">
    <form method="POST" action="{{ $target->exists ? route('pengguna.update', $target) : route('pengguna.store') }}">
        @csrf
        @method($target->exists ? 'PUT' : 'POST')
        <div class="baris dua">
            <div class="form-grup">
                <label for="nama">Nama lengkap *</label>
                <input id="nama" name="nama" value="{{ old('nama', $target->nama) }}" required maxlength="100">
            </div>
            <div class="form-grup">
                <label for="nama_pengguna">Nama pengguna (username) *</label>
                <input id="nama_pengguna" name="nama_pengguna" value="{{ old('nama_pengguna', $target->nama_pengguna) }}" required maxlength="50">
            </div>
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="kata_sandi">Kata sandi {{ $target->exists ? '(kosongkan bila tidak berubah)' : '*' }}</label>
                <input id="kata_sandi" name="kata_sandi" type="password" minlength="8" autocomplete="new-password" {{ $target->exists ? '' : 'required' }}>
            </div>
            <div class="form-grup">
                <label for="peran">Peran *</label>
                <select id="peran" name="peran" required>
                    <option value="admin" @selected(old('peran', $target->peran ?? 'admin') === 'admin')>Admin (kasir)</option>
                    <option value="owner" @selected(old('peran', $target->peran) === 'owner')>Owner</option>
                </select>
            </div>
        </div>
        <div class="form-grup checkbox-baris">
            <input id="aktif" name="aktif" type="checkbox" value="1" @checked(old('aktif', $target->aktif ?? true))>
            <label for="aktif" style="margin:0">Akun aktif (dapat login)</label>
        </div>
        <p class="petunjuk-halaman">Kata sandi disimpan dalam bentuk hash bcrypt — tidak pernah dalam teks biasa.</p>
        <div class="aksi">
            <button type="submit" class="tombol primer">Simpan</button>
            <a class="tombol" href="{{ route('pengguna.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
