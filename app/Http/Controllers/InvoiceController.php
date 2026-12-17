<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pengaturan;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /** Halaman siap cetak; seluruh isi berasal dari database (pesanan, rincian, pembayaran, pengaturan). */
    public function tampilkan(Pesanan $pesanan): View
    {
        $pesanan->load(['pelanggan', 'pengguna:id,nama', 'petugasInvoice:id,nama', 'desainer:id,nama', 'rincian.layanan', 'pembayaran.pengguna:id,nama']);

        return view('invoice.print', [
            'pesanan' => $pesanan,
            'daftarPegawai' => Pengguna::where('aktif', true)->orderBy('nama')->get(['id', 'nama']),
            'sudahDibayar' => $pesanan->totalPembayaran(),
            'sisa' => $pesanan->sisaTagihan(),
            'usaha' => [
                'nama' => Pengaturan::ambil('nama_usaha', 'SIMIAN ART DIGITAL PRINTING'),
                'alamat' => Pengaturan::ambil('alamat_usaha'),
                'telepon' => Pengaturan::ambil('telepon_usaha'),
                'catatan' => Pengaturan::ambil('catatan_invoice'),
            ],
            'nomorInvoice' => 'INV-'.str_replace('-', '', $pesanan->kode),
        ]);
    }
    public function simpanPetugas(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $data = $request->validate([
            'id_petugas_invoice' => ['required', 'integer', 'exists:pengguna,id'],
            'id_desainer' => ['nullable', 'integer', 'exists:pengguna,id'],
        ]);

        $pesanan->update($data);

        return redirect()->route('invoice.show', $pesanan)->with('sukses', 'Nama petugas dan desainer disimpan.');
    }
}
