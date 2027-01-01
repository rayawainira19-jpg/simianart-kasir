# Matriks QA H7–H9 — Sistem Kasir Simian Art

* **Tanggal Pengujian:** 18 Desember 2026
* **Status Pengujian:** Selesai (15/15 skenario Lulus)
* **Environment:** Lokal (pengembangan)

Seluruh skenario di bawah telah dijalankan dan diverifikasi langsung pada aplikasi, mencakup alur normal, input kosong, input bukan angka, batas harga, duplikat, *unique ignore*, hapus data, seeder, serta pembatasan akses non-owner.

| No. | Skenario | Jenis | Langkah uji | Hasil yang diharapkan | Status aktual | Catatan hasil uji |
|---:|---|---|---|---|---|---|
| 1 | Beranda publik | Normal | Buka `/` tanpa login | Halaman beranda tampil (HTTP 200) | Lulus | Berfungsi sesuai harapan |
| 2 | Profil publik | Normal | Buka `/profil` tanpa login | Halaman profil tampil (HTTP 200) | Lulus | Berfungsi sesuai harapan |
| 3 | Akses dashboard tanpa login | Batas | Buka `/dashboard` | Dialihkan ke `/login` | Lulus | Berfungsi sesuai harapan |
| 4 | Daftar dan pencarian layanan | Normal | Login Owner, buka Layanan, cari “Baliho” | Daftar sesuai kata pencarian | Lulus | Berfungsi sesuai harapan |
| 5 | Tambah layanan valid | Normal | Isi seluruh kolom dengan data valid | Data tersimpan dan pesan sukses tampil | Lulus | Berfungsi sesuai harapan |
| 6 | Nama layanan kosong | Tidak valid | Simpan form tanpa nama | Penyimpanan ditolak; pesan muncul di kolom nama | Lulus | Berfungsi sesuai harapan |
| 7 | Harga bukan angka | Tidak valid | Coba isi harga dengan huruf / karakter selain angka | Input non-angka ditolak | Lulus | Otomatis hanya menerima angka; huruf/karakter lain tidak bisa diketik di form |
| 8 | Harga nol/negatif | Batas/tidak valid | Isi harga 0 atau angka negatif | Penyimpanan ditolak | Lulus | Angka di bawah nol tidak bisa tersimpan; harga wajib di atas nol |
| 9 | Nama layanan duplikat | Tidak valid | Tambah nama yang sudah ada | Penyimpanan ditolak; pesan duplikat tampil | Lulus | Berfungsi sesuai harapan |
| 10 | Update nama yang sama | Normal | Edit layanan tanpa mengganti namanya | Update berhasil; *unique ignore* bekerja | Lulus | Berfungsi sesuai harapan |
| 11 | Update menjadi nama layanan lain | Tidak valid | Ubah nama menjadi nama milik layanan lain | Update ditolak | Lulus | Berfungsi sesuai harapan |
| 12 | Hapus layanan yang belum dipakai | Normal | Hapus layanan yang tidak terkait pesanan | Data dihapus setelah konfirmasi browser | Lulus | Berfungsi sesuai harapan |
| 13 | Hapus layanan yang sudah dipakai | Batas | Coba hapus layanan yang ada di rincian pesanan | Ditolak; pengguna diminta menonaktifkan layanan | Lulus | Berfungsi sesuai harapan |
| 14 | Admin mengakses master layanan | Akses tidak sah | Login Admin, buka `/layanan` atau kirim DELETE | HTTP 403; data tidak berubah | Lulus | Akses dibedakan dan dibatasi per role; Admin tidak bisa mengakses master layanan, hanya Owner yang berhak menghapus layanan |
| 15 | Seeder data awal | Normal | Jalankan `php artisan migrate:fresh --seed` | Tabel terbentuk, akun Owner/Admin dan 11 layanan tersedia | Lulus | Berfungsi sesuai harapan |

## Pembagian kontribusi & alur PR

- **MOE (Backend):** Controller, Form Request, migration/index unik, policy/middleware, seeder, pengujian backend, dan pemeriksaan log.
- **Nurmasitah (Frontend/UI):** Layout publik, beranda, profil, tampilan tabel dan form layanan, konfirmasi hapus, responsivitas, dan uji tampilan.
- Seluruh anggota wajib membuat branch fitur masing-masing dan mengirim perubahan lewat **Pull Request (PR)**. Setiap PR harus di-review oleh anggota lain sebelum di-merge ke `main`.

## Catatan role dan domain

Instruksi H7 memberi contoh role `admin/staff`. Implementasi proyek Simian Art yang sudah ada menggunakan `owner/admin`, dengan `owner` sebagai pengelola master layanan/pengaturan dan `admin` sebagai petugas operasional. Role tersebut dipertahankan agar fitur lama tidak rusak. Jika instruktur mewajibkan persis `admin/staff`, perubahan role harus disepakati sebagai perubahan desain sistem, bukan diganti diam-diam.

Template H8 menyebut tabel `menus` dan `daily_orders` untuk Warung Tegal. Proyek ini adalah sistem kasir percetakan, sehingga master data yang setara adalah tabel `layanan` dan transaksi menggunakan tabel `pesanan` beserta `rincian_pesanan`.
