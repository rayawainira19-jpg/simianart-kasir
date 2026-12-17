@extends('layouts.app')
@section('judul', 'Pengeluaran')

@section('isi')
<h1>Pengeluaran Operasional</h1>
<p class="petunjuk-halaman">Pencatatan pengeluaran hanya dapat dilakukan oleh Owner. Setiap transaksi mengurangi kas atau rekening sesuai sumber dana yang dipilih.</p>

<div class="kpi-grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">
    <div class="kpi navy"><div class="kpi-label">Total Pengeluaran Kas (sesuai filter)</div><div class="kpi-nilai">{{ format_rp($totalKas) }}</div></div>
    <div class="kpi aksen"><div class="kpi-label">Total Pengeluaran Rekening (sesuai filter)</div><div class="kpi-nilai">{{ format_rp($totalRekening) }}</div></div>
</div>

<div class="kartu">
    <h2>Catat Pengeluaran Baru</h2>
    <form method="POST" action="{{ route('pengeluaran.store') }}" class="form-kotak">
        @csrf
        <div class="baris dua">
            <div class="form-grup">
                <label for="waktu_pengeluaran">Tanggal dan waktu *</label>
                <input id="waktu_pengeluaran" type="datetime-local" name="waktu_pengeluaran" value="{{ old('waktu_pengeluaran', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div class="form-grup">
                <label for="kategori">Kategori *</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item }}" @selected(old('kategori') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-grup">
            <label for="uraian">Uraian pengeluaran *</label>
            <input id="uraian" name="uraian" maxlength="255" value="{{ old('uraian') }}" placeholder="Contoh: pembelian tinta printer atau kertas A3" required>
        </div>
        <div class="baris dua">
            <div class="form-grup">
                <label for="nominal">Nominal (Rp) *</label>
                <input id="nominal" type="number" name="nominal" min="0.01" step="0.01" value="{{ old('nominal') }}" required>
            </div>
            <div class="form-grup">
                <label for="sumber_dana">Sumber dana *</label>
                <select id="sumber_dana" name="sumber_dana" required>
                    <option value="kas" @selected(old('sumber_dana') === 'kas')>Kas tunai</option>
                    <option value="rekening" @selected(old('sumber_dana') === 'rekening')>Rekening bank</option>
                </select>
                <div class="petunjuk">Pilih sumber uang yang benar-benar digunakan untuk membayar.</div>
            </div>
        </div>
        <div class="form-grup">
            <label for="metode_pembayaran">Metode pembayaran (opsional)</label>
            <input id="metode_pembayaran" name="metode_pembayaran" maxlength="50" value="{{ old('metode_pembayaran') }}" placeholder="Contoh: tunai, transfer, debit">
        </div>
        <div class="form-grup">
            <label for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="2">{{ old('catatan') }}</textarea>
        </div>
        <button class="tombol primer" type="submit">Simpan Pengeluaran</button>
    </form>
</div>

<div class="kartu">
    <h2>Riwayat Pengeluaran</h2>
    <form method="GET" action="{{ route('pengeluaran.index') }}" class="filter">
        <div class="form-grup"><label for="dari">Dari tanggal</label><input id="dari" type="date" name="dari" value="{{ $dari }}"></div>
        <div class="form-grup"><label for="sampai">Sampai tanggal</label><input id="sampai" type="date" name="sampai" value="{{ $sampai }}"></div>
        <button class="tombol sekunder" type="submit">Terapkan</button>
        <a class="tombol sekunder" href="{{ route('pengeluaran.index') }}">Reset</a>
    </form>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Tanggal</th><th>Kategori / Uraian</th><th>Sumber Dana</th><th class="angka">Nominal</th><th>Dicatat oleh</th></tr></thead>
            <tbody>
            @forelse ($daftar as $item)
                <tr>
                    <td>{{ $item->waktu_pengeluaran->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $item->kategori }}</strong><br>{{ $item->uraian }}@if($item->catatan)<br><small>{{ $item->catatan }}</small>@endif</td>
                    <td>{{ $item->sumber_dana === 'kas' ? 'Kas tunai' : 'Rekening bank' }}</td>
                    <td class="angka">{{ format_rp($item->nominal) }}</td>
                    <td>{{ $item->pengguna?->nama }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada pengeluaran pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:1rem">{{ $daftar->links('pagination.sederhana') }}</div>
</div>
@endsection
