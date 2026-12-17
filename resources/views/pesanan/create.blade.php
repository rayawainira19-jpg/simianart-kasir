@extends('layouts.app')
@section('judul', 'Pesanan Baru')
@push('css')
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
@endpush

@section('isi')
<h1>Pesanan Baru</h1>
<p class="petunjuk-halaman">Harga dan subtotal dihitung di server dari tabel layanan; angka di layar hanya pratinjau.</p>

<form method="POST" action="{{ route('pesanan.store') }}" id="form-pesanan">
    @csrf

    <div class="kartu">
        <h2>1. Pelanggan</h2>
        <div class="form-grup checkbox-baris">
            <input type="radio" id="mode-lama" name="mode_pelanggan" value="lama" @checked(!old('mode_pelanggan') || old('mode_pelanggan') === 'lama' || old('id_pelanggan'))>
            <label for="mode-lama" style="margin:0">Gunakan pelanggan lama</label>
            <input type="radio" id="mode-baru" name="mode_pelanggan" value="baru" @checked(old('mode_pelanggan') === 'baru' && !old('id_pelanggan'))>
            <label for="mode-baru" style="margin:0">Pelanggan baru</label>
        </div>
        <div id="blok-pelanggan-lama">
            <div class="form-grup">
                <label for="id_pelanggan">Pilih pelanggan</label>
                <select id="id_pelanggan" name="id_pelanggan">
                    <option value="">— pilih —</option>
                    @foreach ($pelanggan as $p)
                        <option value="{{ $p->id }}" @selected(old('id_pelanggan') == $p->id)>
                            {{ $p->nama }} ({{ ucfirst($p->jenis) }}){{ $p->pelanggan_terpercaya ? ' — terpercaya' : '' }}
                        </option>
                    @endforeach
                </select>
                <p class="petunjuk">Pelanggan terpercaya bebas aturan DP 50%; pelanggan baru/non-terpercaya wajib DP minimal 50%.</p>
            </div>
        </div>
        <div id="blok-pelanggan-baru" hidden>
            <div class="baris dua">
                <div class="form-grup">
                    <label for="pb-nama">Nama *</label>
                    <input id="pb-nama" name="pelanggan_baru[nama]" value="{{ old('pelanggan_baru.nama') }}">
                </div>
                <div class="form-grup">
                    <label for="pb-jenis">Jenis *</label>
                    <select id="pb-jenis" name="pelanggan_baru[jenis]">
                        @foreach (['perorangan', 'event', 'instansi'] as $opsi)
                            <option value="{{ $opsi }}" @selected(old('pelanggan_baru.jenis') === $opsi)>{{ ucfirst($opsi) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="baris dua">
                <div class="form-grup">
                    <label for="pb-telepon">Nomor telepon</label>
                    <input id="pb-telepon" name="pelanggan_baru[no_telepon]" value="{{ old('pelanggan_baru.no_telepon') }}">
                </div>
                <div class="form-grup">
                    <label for="pb-alamat">Alamat</label>
                    <input id="pb-alamat" name="pelanggan_baru[alamat]" value="{{ old('pelanggan_baru.alamat') }}">
                </div>
            </div>
        </div>
    </div>

    <div class="kartu">
        <h2>2. Waktu dan Catatan</h2>
        <div class="baris dua">
            <div class="form-grup">
                <label for="waktu_pesan">Waktu pesan</label>
                <input id="waktu_pesan" name="waktu_pesan" type="datetime-local" value="{{ old('waktu_pesan', now()->format('Y-m-d\TH:i')) }}">
            </div>
            <div class="form-grup">
                <label for="waktu_ambil">Waktu pengambilan *</label>
                <input id="waktu_ambil" name="waktu_ambil" type="datetime-local" required value="{{ old('waktu_ambil') }}">
            </div>
        </div>
        <div class="form-grup">
            <label for="catatan">Catatan pesanan</label>
            <textarea id="catatan" name="catatan" rows="2" maxlength="1000">{{ old('catatan') }}</textarea>
        </div>
    </div>

    <div class="kartu">
        <h2>3. Rincian Layanan</h2>
        <div id="daftar-rincian">{{ old('rincian') ? '' : '' }}</div>
        <button type="button" class="tombol navy" id="tambah-rincian"><x-icon name="tambah"/> Tambah Rincian</button>
        <div class="rincian-harga" style="margin-top:1rem;font-size:1rem">
            <span>TOTAL PESANAN</span>
            <strong id="total-pratinjau" style="font-size:1.25rem">Rp 0</strong>
        </div>
    </div>

    <div class="aksi" style="margin-top:1rem">
        <button type="submit" class="tombol primer">Simpan Pesanan</button>
        <a class="tombol" href="{{ route('pesanan.index') }}">Batal</a>
    </div>
</form>
@endsection

@push('skrip')
<script>
    window.LAYANAN = @js($layanan->map(fn ($l) => [
        'id' => $l->id,
        'nama' => $l->nama,
        'kategori' => $l->kategori,
        'cara_hitung' => $l->cara_hitung,
        'harga' => (float) $l->harga,
        'satuan' => $l->satuan,
    ])->values()->all());
    window.LAMA_RINCIAN = @js(old('rincian') ?? []);
</script>
<script src="{{ asset('js/pesanan.js') }}"></script>
@endpush
