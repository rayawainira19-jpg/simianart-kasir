<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\LayananPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    /**
     * Mencatat pembayaran DP atau pelunasan. Tidak ada route edit/hapus:
     * riwayat pembayaran tidak boleh ditimpa (FSD FK-06, KS-09; koreksi menunggu keputusan owner).
     */
    public function simpan(Request $request, Pesanan $pesanan, LayananPembayaran $layananPembayaran): RedirectResponse
    {
        $data = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0.01'],
            'metode' => ['required', Rule::in(Pembayaran::METODE)],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.',
            'nominal.min' => 'Nominal pembayaran harus lebih dari nol.',
        ]);

        $layananPembayaran->catat($pesanan, $data, $request->user());

        return back()->with('sukses', 'Pembayaran tercatat.');
    }
}
