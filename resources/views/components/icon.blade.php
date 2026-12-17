@props(['name', 'ukuran' => 18])

@php
$jalur = [
    'dashboard' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 10v10h5v-6h4v6h5V10"/>',
    'pelanggan' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.4 3.4-5.5 6.5-5.5s5.7 2.1 6.5 5.5"/><circle cx="17.5" cy="9" r="2.5"/><path d="M15.5 14.6c2.9.3 5.2 2.1 6 5.4"/>',
    'layanan' => '<path d="M4 7h16M4 7v12a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V7"/><path d="M4 7l2-3h12l2 3"/><path d="M9 11h6"/>',
    'pesanan' => '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M8 8h8M8 12h8M8 16h5"/>',
    'tagihan' => '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M8 7h8M8 11h3M13 11h3M8 15h3M13 15h3"/>',
    'invoice' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
    'laporan' => '<path d="M4 20V10M10 20V4M16 20v-7M20 20H4"/>',
    'pengguna' => '<circle cx="12" cy="7.5" r="3.5"/><path d="M5 20c1-3.7 3.9-6 7-6s6 2.3 7 6"/>',
    'pengaturan' => '<circle cx="12" cy="12" r="3"/><path d="M12 2.8 14 5h4v4l2.2 3L18 15v4h-4l-2 2.2L10 19H6v-4l-2.2-3L6 9V5h4z"/>',
    'promo' => '<path d="M4 10v4a1 1 0 0 0 1 1h3l7 4V5l-7 4H5a1 1 0 0 0-1 1z"/><path d="M18 9a4 4 0 0 1 0 6"/>',
    'keluar' => '<path d="M9 4H5v16h4"/><path d="M14 8l4 4-4 4M18 12H9"/>',
    'bayar' => '<rect x="3" y="6" width="18" height="12" rx="1.5"/><path d="M3 10h18M7 15h4"/>',
    'tambah' => '<path d="M12 5v14M5 12h14"/>',
    'ubah' => '<path d="M4 20h4l11-11-4-4L4 16z"/>',
    'telepon' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
    'wa' => '<path d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3z"/><path d="M9 9.5c.5 3 2.5 5 5.5 5.5l1-1.5-2-1-1 .8a6 6 0 0 1-1.8-1.8l.8-1-1-2z"/>',
    'jam' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
    'lunas' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
]
@endphp
<svg {{ $attributes->merge(['class' => 'ikon']) }} width="{{ $ukuran }}" height="{{ $ukuran }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">@switch($name)
@case('dashboard') {!! $jalur['dashboard'] !!} @break
@case('pelanggan') {!! $jalur['pelanggan'] !!} @break
@case('layanan') {!! $jalur['layanan'] !!} @break
@case('pesanan') {!! $jalur['pesanan'] !!} @break
@case('tagihan') {!! $jalur['tagihan'] !!} @break
@case('invoice') {!! $jalur['invoice'] !!} @break
@case('laporan') {!! $jalur['laporan'] !!} @break
@case('pengguna') {!! $jalur['pengguna'] !!} @break
@case('pengaturan') {!! $jalur['pengaturan'] !!} @break
@case('promo') {!! $jalur['promo'] !!} @break
@case('keluar') {!! $jalur['keluar'] !!} @break
@case('bayar') {!! $jalur['bayar'] !!} @break
@case('tambah') {!! $jalur['tambah'] !!} @break
@case('ubah') {!! $jalur['ubah'] !!} @break
@case('telepon') {!! $jalur['telepon'] !!} @break
@case('wa') {!! $jalur['wa'] !!} @break
@case('jam') {!! $jalur['jam'] !!} @break
@case('lunas') {!! $jalur['lunas'] !!} @break
@default('')
@endswitch</svg>
