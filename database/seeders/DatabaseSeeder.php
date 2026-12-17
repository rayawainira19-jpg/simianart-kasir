<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal: akun Owner dan Admin, layanan sesuai 4 kategori ERD, dan kunci pengaturan.
     * Harga batu nisan ditentukan oleh pilihan ukuran di form pesanan; harga custom diisi kasir.
     */
    public function run(): void
    {
        Pengguna::create([
            'nama' => 'Owner Simian Art',
            'nama_pengguna' => 'owner',
            'kata_sandi' => Hash::make('simianowner123'),
            'peran' => 'owner',
            'aktif' => true,
        ]);

        Pengguna::create([
            'nama' => 'Admin Kasir',
            'nama_pengguna' => 'admin',
            'kata_sandi' => Hash::make('simianadmin123'),
            'peran' => 'admin',
            'aktif' => true,
        ]);

        foreach ($this->layananAwal() as $baris) {
            Layanan::create($baris);
        }

        Pengaturan::simpan('nama_usaha', 'SIMIAN ART DIGITAL PRINTING');
        Pengaturan::simpan('alamat_usaha', null);
        Pengaturan::simpan('telepon_usaha', null);
        Pengaturan::simpan('catatan_invoice', 'Terima kasih atas kepercayaan Anda.');
    }

    private function layananAwal(): array
    {
        return [
            ['nama' => 'Baliho', 'satuan' => 'm²', 'kategori' => 'baliho', 'cara_hitung' => 'per_m2', 'harga' => '100000.00', 'aktif' => true],
            ['nama' => 'Decal Stiker', 'satuan' => 'm²', 'kategori' => 'stiker', 'cara_hitung' => 'per_m2', 'harga' => '60000.00', 'aktif' => true],
            ['nama' => 'Batu Nisan', 'satuan' => 'm²', 'kategori' => 'nisan', 'cara_hitung' => 'per_m2', 'harga' => '400000.00', 'aktif' => true],
            ['nama' => 'Stempel', 'satuan' => 'pcs', 'kategori' => 'stempel', 'cara_hitung' => 'tetap', 'harga' => '55000.00', 'aktif' => true],
            ['nama' => 'Stiker', 'satuan' => 'm²', 'kategori' => 'stiker', 'cara_hitung' => 'per_m2', 'harga' => '0.00', 'aktif' => false],
            ['nama' => 'Stiker One Way', 'satuan' => 'm²', 'kategori' => 'stiker', 'cara_hitung' => 'per_m2', 'harga' => '0.00', 'aktif' => false],
            ['nama' => 'Cutting', 'satuan' => 'cm', 'kategori' => 'stiker', 'cara_hitung' => 'tetap', 'harga' => '0.00', 'aktif' => false],
            ['nama' => 'ID Card', 'satuan' => 'pcs', 'kategori' => 'lainnya', 'cara_hitung' => 'tetap', 'harga' => '0.00', 'aktif' => false],
            ['nama' => 'Undangan', 'satuan' => 'lembar', 'kategori' => 'lainnya', 'cara_hitung' => 'tetap', 'harga' => '0.00', 'aktif' => false],
            ['nama' => 'Neon Box', 'satuan' => 'unit', 'kategori' => 'lainnya', 'cara_hitung' => 'tetap', 'harga' => '0.00', 'aktif' => false],
            ['nama' => 'Name Tag', 'satuan' => 'pcs', 'kategori' => 'lainnya', 'cara_hitung' => 'tetap', 'harga' => '0.00', 'aktif' => false],
        ];
    }
}
