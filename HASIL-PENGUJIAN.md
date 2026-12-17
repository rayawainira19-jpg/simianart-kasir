# Catatan Pengujian — Simian Art

## Status paket perbaikan H7–H9

Paket ini menambahkan dan/atau memperbaiki:

- Beranda publik `/` dan Profil `/profil`.
- CRUD master layanan termasuk pencarian, tambah, ubah, hapus, konfirmasi, dan pesan flash.
- `StoreLayananRequest` dan `UpdateLayananRequest` untuk validasi terpisah, termasuk validasi nama unik dan pengabaian ID sendiri saat update.
- Policy hapus layanan dan pembatasan Owner.
- Unique index database pada `layanan.nama`.
- Test feature untuk halaman publik, CRUD, validasi, otorisasi, dan seeder.
- Matriks QA 15 skenario di `MATRiks-QA-H7-H9.md`.

## Pemeriksaan yang dilakukan saat penyusunan paket

- PHP syntax lint pada file aplikasi, route, migration, seeder, dan test: berhasil.
- `php artisan route:list --path=layanan`: berhasil; 6 route layanan terdaftar.
- `php artisan route:list --path=profil`: berhasil; route profil terdaftar.

## Pemeriksaan yang belum dapat diklaim lulus

- `php artisan test` belum dapat dijalankan pada lingkungan penyusunan karena ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` tidak tersedia.
- `php artisan migrate:fresh --seed` belum dapat diverifikasi pada lingkungan penyusunan karena driver PDO SQLite tidak tersedia.
- `npm run build` belum berhasil pada lingkungan penyusunan karena native binding Rolldown/Vite untuk Linux tidak tersedia pada `node_modules` yang ikut berasal dari komputer Windows.

Karena itu, anggota kelompok wajib menjalankan ulang pengujian pada Laragon/komputer mereka setelah mengekstrak paket dan memasang dependensi sesuai README. Isi status aktual pada matriks QA berdasarkan hasil yang benar-benar terlihat.
