<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /** Daftar pesanan dengan sisa tagihan; pencarian, filter, dan tombol pengingat WhatsApp manual. */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $jenis = (string) $request->query('jenis');

        $kandidat = Pesanan::query()
            ->where('status_pengerjaan', '!=', 'batal')
            ->where('status_bayar', '!=', 'lunas')
            ->withSum('pembayaran as sudah_bayar', 'nominal')
            ->with('pelanggan:id,nama,no_telepon,jenis')
            ->orderBy('waktu_ambil')
            ->get()
            ->filter(fn (Pesanan $p) => (float) $p->sisaTagihan() > 0)
            ->when($q !== '', fn ($kumpulan) => $kumpulan->filter(fn (Pesanan $p) => $p->cocokCarian($q)))
            ->when($jenis !== '', fn ($kumpulan) => $kumpulan->filter(fn (Pesanan $p) => $p->pelanggan->jenis === $jenis))
            ->values();

        $halaman = $request->integer('page', 1) ?: 1;
        $perPage = 15;
        $tagihan = new LengthAwarePaginator(
            $kandidat->forPage($halaman, $perPage),
            $kandidat->count(),
            $perPage,
            $halaman,
            ['path' => route('tagihan.index'), 'query' => $request->query()],
        );

        return view('tagihan.index', [
            'tagihan' => $tagihan,
            'q' => $q,
            'jenis' => $jenis,
            'totalSisa' => $kandidat->sum(fn (Pesanan $p) => (float) $p->sisaTagihan()),
        ]);
    }
}
