<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        return view('public.beranda', [
            'namaUsaha' => Pengaturan::ambil('nama_usaha', 'SIMIAN ART DIGITAL PRINTING'),
            'layanan' => [
                ['nama' => 'Baliho & Banner', 'deskripsi' => 'Media promosi untuk usaha, acara, dan kebutuhan informasi.'],
                ['nama' => 'Stiker & Decal', 'deskripsi' => 'Cetak stiker untuk kebutuhan promosi dan identitas.'],
                ['nama' => 'Stempel & Nisan', 'deskripsi' => 'Layanan stempel serta pembuatan nisan sesuai kebutuhan.'],
                ['nama' => 'Cetak Dokumen', 'deskripsi' => 'Layanan cetak dokumen dan kebutuhan cetak lainnya.'],
            ],
        ]);
    }

    public function profil(): View
    {
        return view('public.profil', [
            'namaUsaha' => Pengaturan::ambil('nama_usaha', 'SIMIAN ART DIGITAL PRINTING'),
            'alamat' => Pengaturan::ambil('alamat_usaha'),
            'telepon' => Pengaturan::ambil('telepon_usaha'),
        ]);
    }
}
