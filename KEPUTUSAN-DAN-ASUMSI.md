# Keputusan Desain dan Asumsi — Sistem Kasir Simian Art

Dokumen ini mencatat keputusan yang diterapkan saat implementasi, dipetakan ke temuan pada dokumen
"Reviu ERD Sistem Kasir Simian Art" (T-01 s.d. T-10, K-01 s.d. K-07), serta asumsi yang masih
**menunggu konfirmasi Owner** sebelum dipakai penuh di operasional nyata.

## 1. Keputusan yang sudah diterapkan

| Kode | Keputusan | Penerapan di kode |
|------|-----------|-------------------|
| K-02 | Status pembayaran | Kolom `pesanan.status_bayar` **dipertahankan** dan disinkron otomatis setiap pembayaran disimpan (`LayananPembayaran::sinkronStatusBayar`), dihitung ulang dari pembayaran valid — tidak pernah diubah manual |
| K-03 | Penamaan peran | Enum `owner, admin` mengikuti ERD; jika Owner memilih "master", ubah nilai enum pada migrasi + seeder (murah sebelum data nyata masuk) |
| K-04 | Posisi tabel promo | Tabel `promo` dibuat sesuai ERD (dikelola Owner), tetapi **tidak dipakai** dalam perhitungan harga karena mekanisme promo belum ditentukan |
| K-07 | Kolom waktu | Tetap `dibuat_pada` / `diubah_pada` (Bahasa Indonesia, konsisten ERD); ditangani lewat konstanta `CREATED_AT`/`UPDATED_AT` di setiap model — tidak butuh `created_at` Laravel |
| T-01 | Salah ketik ERD | Kolom memakai nama benar `pelanggan_terpercaya` |
| T-03 | Dua sumber kebenaran | Ditutup dengan aturan sinkron di atas; form pembayaran tidak menyimpan status manual |
| T-05 | Validasi cara hitung | `per_m2`: panjang/lebar wajib > 0, ditegakkan di service; `tetap`: ukuran tidak dipakai; dicatat di rincian |
| T-09 | Biaya revisi ke-4 | Kolom `jumlah_revisi` dicatat; **biayanya dimasukkan Admin ke `biaya_desain`** (sesuai FSD), pratinjau form menjelaskannya |
| T-10 | Koreksi pembayaran (FK-11) | **Belum diimplementasi** — tidak ada route edit/hapus pembayaran untuk siapa pun; riwayat permanen. Menunggu keputusan Owner (tabel koreksi atau prosedur manual) |
| T-07 | Konvensi penamaan | Skema mengikuti ERD Bahasa Indonesia (`pengguna`, `pesanan`, dst.) |
| — | Audit aktivitas penting | Disimpan sebagai **log aplikasi terstruktur** (`storage/logs`, pesan `pembayaran.dicatat`, `pesanan.status_diubah`) — bukan tabel baru, agar ERD tidak diubah tanpa persetujuan. Jika Owner menyetujui tabel `audit_log`, migrasi baru dapat ditambahkan |

## 2. Asumsi yang perlu dikonfirmasi Owner (K-01, K-05, K-06 + lainnya)

1. **Cara hitung per layanan (K-01 terkait T-05)** — seeder menetapkan sementara: baliho dan decal
   stiker `per_m2`; **batu nisan `per_m2` dan stempel `tetap` adalah tebakan** dan wajib dikonfirmasi;
   semuanya dapat diubah di menu Layanan tanpa mengubah database.
2. **Kategori layanan** — mengikuti ERD (4 nilai). Layanan lain di papan nama usaha (neon box, jilid,
   pas foto, print, dll.) **sengaja belum dimasukkan** sampai kategori final disetujui (K-01).
3. **Pelanggan terpercaya** — hanya Owner yang dapat menandai/menandai ulang (kolom berdampak ke
   aturan DP); Admin dapat menambah data pelanggan biasa.
4. **Definisi aturan DP** — non-terpercaya: pembayaran pertama pesanan wajib ≥ 50% total. Terpercaya:
   bebas DP (boleh lunas di pengambilan). Batas nominal "pelanggan baru vs lama" mengikuti flag
   `pelanggan_terpercaya` — definisi formal masih pertanyaan terbuka di PRD.
5. **Kode pesanan** — format `SA-YYYYMMDD-NNNN` berurutan per hari; nomor invoice = `INV-` + kode
   pesanan tanpa tanda hubung. Jika Owner ingin format lain, ubah `Pesanan::buatKode()`.
6. **Laporan Admin** — Admin hanya melihat laporan harian (KS-07); mingguan/tahunan khusus Owner.
7. **Zona waktu** — `Asia/Jakarta` pada `.env` (`APP_TIMEZONE`).
8. **Pesanan batal** — tetap tersimpan beserta pembayarannya (riwayat tidak dihapus), tetapi tidak
   muncul di daftar tagihan dan tidak dihitung dalam laporan nilai pesanan.
9. **Nota nonpesanan (K-06, KS-06)** — belum diimplementasi, menunggu keputusan Owner.
10. **Ekspor Excel (KS-08)** — tidak diimplementasi sesuai batasan fitur tahap 1.
11. **Logo invoice** — masih penanda teks "SA" bergaya; berkas logo asli dapat ditambahkan Owner
    nanti di view invoice.
12. **QRIS** — hanya metode pencatatan; tanpa integrasi otomatis (batasan master prompt).
