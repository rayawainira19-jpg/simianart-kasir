# Kasir Simian Art — proyek bersih (logo + format Rupiah)

Folder ini proyek Laravel lengkap, SIAP DIEKSTRAK ke folder baru (jangan menimpa proyek lama).
Tidak ada: vendor, node_modules, data lama. `.env` memakai APP_KEY baru; `database/database.sqlite` kosong.

1. Ekstrak ke D:\laragon\www\kasir-bersih
2. Jalankan SETUP.bat (composer install, npm install, npm run build, migrate:fresh --seed, tes)
3. php artisan serve -> http://127.0.0.1:8000

Role: owner + admin (sesuai PRD/FSD). Akun awal: lihat database/seeders/DatabaseSeeder.php.
Fitur: layanan & harga, pelanggan, pesanan + hitung otomatis, pembayaran DP/lunas, tagihan, invoice,
laporan, promo, akun, pengaturan. Format Rupiah titik ribuan di semua input nominal; logo di sidebar, login, invoice.
Belum termasuk pekerjaan kelompok di GitHub (web publik, satuan layanan).


## Revisi layanan dan laporan (10 Desember 2026)
- Batu Nisan: 20 x 30 cm Rp400.000; 30 x 40 cm Rp600.000; 40 x 60 cm Rp900.000.
- Ukuran custom: kasir mengisi panjang, lebar, dan harga manual saat membuat pesanan. Harga disimpan sebagai snapshot transaksi.
- Laporan Excel periode harian, mingguan, dan bulanan tersedia melalui tombol Unduh Excel Periode Ini (akses Owner). Berkas berisi ringkasan, rincian pesanan, dan rincian pembayaran.


## Periode laporan (4 pilihan)
Menu laporan mempertahankan empat periode:
1. Harian
2. Mingguan
3. Bulanan
4. Tahunan

Laporan tahunan tetap tersedia khusus Owner dan ekspor Excel tahunannya tetap menggunakan tombol **Unduh Rekap Excel**. Ekspor harian, mingguan, dan bulanan menggunakan tombol **Unduh Excel Periode Ini**.
