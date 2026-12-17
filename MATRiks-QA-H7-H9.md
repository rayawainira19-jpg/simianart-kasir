# Matriks QA H7–H9 — Sistem Kasir Simian Art

Tanggal pengujian aktual harus diisi oleh anggota kelompok setelah menjalankan aplikasi pada komputer pengembang. Status di bawah adalah target/hasil yang diharapkan, bukan klaim bahwa semua skenario telah dijalankan.

| No. | Skenario | Jenis | Langkah uji | Hasil yang diharapkan | Status aktual |
|---:|---|---|---|---|---|
| 1 | Beranda publik | Normal | Buka `/` tanpa login | Halaman beranda tampil (HTTP 200) | Belum diuji di mesin pengembang |
| 2 | Profil publik | Normal | Buka `/profil` tanpa login | Halaman profil tampil (HTTP 200) | Belum diuji di mesin pengembang |
| 3 | Akses dashboard tanpa login | Batas | Buka `/dashboard` | Dialihkan ke `/login` | Belum diuji di mesin pengembang |
| 4 | Daftar dan pencarian layanan | Normal | Login Owner, buka Layanan, cari “Baliho” | Daftar sesuai kata pencarian | Belum diuji di mesin pengembang |
| 5 | Tambah layanan valid | Normal | Isi seluruh kolom dengan data valid | Data tersimpan dan pesan sukses tampil | Belum diuji di mesin pengembang |
| 6 | Nama layanan kosong | Tidak valid | Simpan form tanpa nama | Penyimpanan ditolak; pesan muncul di kolom nama | Belum diuji di mesin pengembang |
| 7 | Harga bukan angka | Tidak valid | Isi harga dengan teks | Penyimpanan ditolak; pesan validasi harga tampil | Belum diuji di mesin pengembang |
| 8 | Harga nol/negatif | Batas/tidak valid | Isi harga 0 atau angka negatif | Penyimpanan ditolak | Belum diuji di mesin pengembang |
| 9 | Nama layanan duplikat | Tidak valid | Tambah nama yang sudah ada | Penyimpanan ditolak; pesan duplikat tampil | Belum diuji di mesin pengembang |
| 10 | Update nama yang sama | Normal | Edit layanan tanpa mengganti namanya | Update berhasil; unique ignore bekerja | Belum diuji di mesin pengembang |
| 11 | Update menjadi nama layanan lain | Tidak valid | Ubah nama menjadi nama milik layanan lain | Update ditolak | Belum diuji di mesin pengembang |
| 12 | Hapus layanan yang belum dipakai | Normal | Hapus layanan yang tidak terkait pesanan | Data dihapus setelah konfirmasi browser | Belum diuji di mesin pengembang |
| 13 | Hapus layanan yang sudah dipakai | Batas | Coba hapus layanan yang ada di rincian pesanan | Ditolak; pengguna diminta menonaktifkan layanan | Belum diuji di mesin pengembang |
| 14 | Admin mengakses master layanan | Akses tidak sah | Login Admin, buka `/layanan` atau kirim DELETE | HTTP 403; data tidak berubah | Belum diuji di mesin pengembang |
| 15 | Seeder data awal | Normal | Jalankan `php artisan migrate:fresh --seed` | Tabel terbentuk, akun Owner/Admin dan 11 layanan tersedia | Belum diuji di mesin pengembang |

## Pembagian kontribusi

- **MOE (Backend):** Controller, Form Request, migration/index unik, policy/middleware, seeder, pengujian backend, dan pemeriksaan log.
- **Nurmasitah (Frontend/UI):** Layout publik, beranda, profil, tampilan tabel dan form layanan, konfirmasi hapus, responsivitas, dan uji tampilan.
- Keduanya membuat branch fitur dan Pull Request masing-masing. Setiap PR harus diperiksa anggota lain sebelum merge.

## Catatan role dan domain

Instruksi H7 memberi contoh role `admin/staff`. Implementasi proyek Simian Art yang sudah ada menggunakan `owner/admin`, dengan `owner` sebagai pengelola master layanan/pengaturan dan `admin` sebagai petugas operasional. Role tersebut dipertahankan agar fitur lama tidak rusak. Jika instruktur mewajibkan persis `admin/staff`, perubahan role harus disepakati sebagai perubahan desain sistem, bukan diganti diam-diam.

Template H8 menyebut tabel `menus` dan `daily_orders` untuk Warung Tegal. Proyek ini adalah sistem kasir percetakan, sehingga master data yang setara adalah tabel `layanan` dan transaksi menggunakan tabel `pesanan` beserta `rincian_pesanan`.
