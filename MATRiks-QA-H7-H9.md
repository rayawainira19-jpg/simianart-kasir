# Matriks QA — Sistem Kasir Simian Art (Fokus Owner)

Diuji 1 Januari 2027 dengan tes otomatis pada salinan proyek di server uji (PHP 8.3, SQLite, paket Symfony 7.4), bukan di komputer pengembang. Tampilan di browser belum diperiksa.

| No. | Skenario | Jenis | Langkah uji | Hasil yang diharapkan | Status aktual |
|---:|---|---|---|---|---|
| 1 | Login Owner | Normal | Masukkan nama pengguna dan kata sandi benar | Masuk ke aplikasi | **Lulus**: data benar diterima |
| 2 | Kata sandi salah | Tidak valid | Login dengan kata sandi salah | Login ditolak | **Lulus**: akses tidak diberikan |
| 3 | Dashboard Owner | Normal | Buka `/dashboard` | Saldo dan piutang tampil | **Lulus**: saldo kas dan total piutang muncul |
| 4 | Tambah layanan valid | Normal | Isi semua kolom dengan benar | Data tersimpan, pesan sukses | **Lulus**: layanan baru tersimpan |
| 5 | Harga layanan nol/negatif | Batas | Isi harga 0 atau -5 | Penyimpanan ditolak | **Lulus**: validasi harga menolak |
| 6 | Nama layanan duplikat | Tidak valid | Tambah nama "Baliho" lagi | Penyimpanan ditolak | **Lulus**: nama ganda ditolak |
| 7 | Hapus layanan terpakai | Batas | Hapus layanan yang ada di pesanan | Ditolak dengan pesan | **Lulus**: data tetap ada |
| 8 | Admin membuka menu Owner | Akses tidak sah | Login Admin, buka Layanan, Pengguna, Pengaturan, Promo | HTTP 403 | **Lulus**: keempat halaman ditolak |
| 9 | Catat pengeluaran | Normal | Simpan pengeluaran kas Rp50.000 | Tersimpan, saldo kas berkurang | **Lulus**: saldo turun Rp50.000 |
| 10 | Pengeluaran nol | Batas | Isi nominal 0 | Penyimpanan ditolak | **Lulus**: data tidak bertambah |
| 11 | Filter pengeluaran | Normal | Pilih rentang tanggal hari ini | Hanya data hari ini tampil | **Lulus**: data lama tidak tampil |
| 12 | Tambah akun Admin | Normal | Isi data akun yang valid | Akun tersimpan | **Lulus**: akun Admin baru terbuat |
| 13 | Kata sandi terlalu pendek | Tidak valid | Buat akun dengan sandi 3 karakter | Ditolak, minimal 8 karakter | **Lulus**: validasi sandi menolak |
| 14 | Owner menonaktifkan diri sendiri | Batas | Ubah peran sendiri menjadi Admin dan nonaktif | Peran dan status tidak berubah | **Lulus**: tetap Owner dan aktif |
| 15 | Laporan tahunan dan Excel | Normal/akses | Owner buka laporan dan unduh Excel; Admin coba unduh | Owner berhasil, Admin 403 | **Lulus**: berkas terunduh, Admin ditolak |

## Pembagian kontribusi

- **Muhamad Albar Raya Hama (Backend):** Controller, Form Request, migration/index unik, policy/middleware, seeder, pengujian backend, dan pemeriksaan log.
- **Nurmasitah (Frontend/UI):** Layout publik, beranda, profil, tampilan tabel dan form, responsivitas, dan uji tampilan.
- Keduanya membuat branch fitur dan Pull Request masing-masing. Setiap PR diperiksa anggota lain sebelum merge.
