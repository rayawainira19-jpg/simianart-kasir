@extends('layouts.app')
@section('judul', $pelanggan->exists ? 'Ubah Pelanggan' : 'Pelanggan Baru')

@section('isi')
<h1>{{ $pelanggan->exists ? 'Ubah Data Pelanggan' : 'Tambah Pelanggan Baru' }}</h1>

<div class="kartu form-kotak">
    <form method="POST" action="{{ $pelanggan->exists ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}">
        @csrf
        @method($pelanggan->exists ? 'PUT' : 'POST')
        <div class="form-grup">
            <label for="nama">Nama *</label>
            <input id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required maxlength="100">
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="no_telepon">Nomor telepon</label>
                <input id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon) }}" maxlength="20" placeholder="08xx / 62xx">
            </div>
            <div class="form-grup">
                <label for="jenis">Jenis pelanggan *</label>
                <select id="jenis" name="jenis" required>
                    @foreach (['perorangan', 'event', 'instansi'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('jenis', $pelanggan->jenis ?? 'perorangan') === $opsi)>{{ ucfirst($opsi) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-grup">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="500">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>
        <div class="form-grup checkbox-baris">
            <input id="pelanggan_terpercaya" name="pelanggan_terpercaya" type="checkbox" value="1"
                   @checked(old('pelanggan_terpercaya', $pelanggan->pelanggan_terpercaya))
                   @unless (auth()->user()->isOwner()) disabled @endunless>
            <label for="pelanggan_terpercaya" style="margin:0">Pelanggan terpercaya (bebas DP minimal 50%)</label>
        </div>
        @unless (auth()->user()->isOwner())
            <p class="petunjuk-halaman">Hanya Owner yang dapat mengubah status pelanggan terpercaya.</p>
        @endunless
        <div class="aksi">
            <button type="submit" class="tombol primer">Simpan</button>
            <a class="tombol" href="{{ route('pelanggan.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
