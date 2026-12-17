@extends('layouts.app')
@section('judul', 'Tagihan')

@section('isi')
<h1>Tagihan Belum Lunas</h1>
<p class="petunjuk-halaman">Sisa tagihan = total pesanan − pembayaran valid. Pesanan batal tidak ditampilkan. Pengingat dikirim manual lewat WhatsApp.</p>

<form method="GET" class="filter">
    <div class="form-grup kiri">
        <label for="q">Cari kode pesanan atau nama pelanggan</label>
        <input id="q" name="q" value="{{ $q }}">
    </div>
    <div class="form-grup">
        <label for="jenis">Jenis pelanggan</label>
        <select id="jenis" name="jenis">
            <option value="">Semua</option>
            @foreach (['perorangan', 'event', 'instansi'] as $j)
                <option value="{{ $j }}" @selected($jenis === $j)>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
    </div>
    <button class="tombol navy">Terapkan</button>
    @if ($q !== '' || $jenis !== '')<a class="tombol" href="{{ route('tagihan.index') }}">Reset</a>@endif
</form>

<div class="peringatan info">Total sisa tagihan tampil: <strong>{{ format_rp($totalSisa) }}</strong></div>

<div class="kartu">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th>Telepon</th><th>Jenis</th><th>Tanggal Pesan</th><th class="angka">Total</th><th class="angka">Dibayar</th><th class="angka">Sisa</th><th>Bayar</th><th>Pengingat</th></tr>
            </thead>
            <tbody>
                @forelse ($tagihan as $t)
                    <tr>
                        <td><strong>{{ $t->kode }}</strong></td>
                        <td>{{ $t->pelanggan?->nama }}</td>
                        <td>{{ $t->pelanggan?->no_telepon ?? '-' }}</td>
                        <td>{{ ucfirst($t->pelanggan?->jenis ?? '-') }}</td>
                        <td>{{ $t->waktu_pesan->format('d/m/y') }}</td>
                        <td class="angka">{{ format_rp($t->total) }}</td>
                        <td class="angka">{{ format_rp($t->sudah_bayar) }}</td>
                        <td class="angka" style="color:var(--merah);font-weight:700">{{ format_rp($t->sisaTagihan()) }}</td>
                        <td><span class="badge {{ badge_status($t->status_bayar) }}">{{ label_status($t->status_bayar) }}</span></td>
                        <td>
                            @if ($t->pelanggan?->teleponWhatsApp())
                                <a class="tombol wa" target="_blank" rel="noopener"
                                   href="https://wa.me/{{ $t->pelanggan->teleponWhatsApp() }}?text={{ rawurlencode('Selamat pagi Bapak/Ibu '.$t->pelanggan->nama.', kami dari SIMIAN ART DIGITAL PRINTING ingin mengingatkan tagihan pesanan '.$t->kode.' dengan sisa '.format_rp($t->sisaTagihan()).'. Terima kasih.') }}">
                                    <x-icon name="wa"/> WA
                                </a>
                            @else
                                <span class="badge badge-nonaktif">Tanpa nomor</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10">Tidak ada tagihan tertunda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $tagihan->links('pagination.sederhana') }}
</div>
@endsection
