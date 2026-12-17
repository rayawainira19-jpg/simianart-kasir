<?php

namespace App\Services;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\RincianPesanan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Membuat pesanan lengkap dengan rincian di dalam satu transaksi database.
 * Harga dan subtotal selalu dihitung ulang dari tabel layanan (snapshot disimpan di rincian_pesanan).
 */
class LayananPesanan
{
    public function simpan(array $data, array $rincian, Pengguna $pencatat): Pesanan
    {
        return DB::transaction(function () use ($data, $rincian, $pencatat) {
            if (empty($rincian)) {
                throw ValidationException::withMessages(['rincian' => 'Pesanan harus memiliki minimal satu rincian layanan.']);
            }

            $pelanggan = $this->selesaikanPelanggan($data);
            $waktuPesan = \Illuminate\Support\Carbon::parse($data['waktu_pesan'] ?? now());
            $waktuAmbil = \Illuminate\Support\Carbon::parse($data['waktu_ambil']);

            if ($waktuAmbil->lte($waktuPesan)) {
                throw ValidationException::withMessages(['waktu_ambil' => 'Waktu pengambilan harus setelah waktu pesan.']);
            }

            $pesanan = Pesanan::create([
                'kode' => Pesanan::buatKode($waktuPesan),
                'id_pelanggan' => $pelanggan->id,
                'id_pengguna' => $pencatat->id,
                'waktu_pesan' => $waktuPesan,
                'waktu_ambil' => $waktuAmbil,
                'status_pengerjaan' => 'baru',
                'status_bayar' => 'belum',
                'total' => '0.00',
                'catatan' => $data['catatan'] ?? null,
            ]);

            $total = '0.00';

            foreach ($rincian as $baris) {
                $layanan = Layanan::query()->lockForUpdate()->findOrFail($baris['id_layanan']);

                if (! $layanan->aktif) {
                    throw ValidationException::withMessages(['rincian' => "Layanan {$layanan->nama} sudah tidak aktif."]);
                }

                $jumlah = (int) $baris['jumlah'];

                if ($jumlah < 1) {
                    throw ValidationException::withMessages(['rincian' => 'Jumlah harus lebih dari nol.']);
                }

                $panjang = $baris['panjang_m'] ?? null;
                $lebar = $baris['lebar_m'] ?? null;
                $hargaSatuan = (string) $layanan->harga;
                $keterangan = $baris['keterangan'] ?? null;
                $subtotalNisan = null;

                if ($layanan->kategori === 'nisan') {
                    $ukuran = $baris['ukuran_nisan'] ?? '';
                    $hargaUkuran = ['20x30' => '400000.00', '30x40' => '600000.00', '40x60' => '900000.00'];
                    if ($ukuran === 'custom') {
                        $panjangCm = (float) ($baris['panjang_custom_cm'] ?? 0);
                        $lebarCm = (float) ($baris['lebar_custom_cm'] ?? 0);
                        $hargaManual = (float) ($baris['harga_nisan_manual'] ?? 0);
                        if ($panjangCm <= 0 || $lebarCm <= 0 || $hargaManual <= 0) {
                            throw ValidationException::withMessages(['rincian' => 'Ukuran panjang, lebar, dan harga custom nisan wajib diisi.']);
                        }
                        $panjang = number_format($panjangCm / 100, 2, '.', '');
                        $lebar = number_format($lebarCm / 100, 2, '.', '');
                        $hargaSatuan = number_format($hargaManual, 2, '.', '');
                        $labelUkuran = 'Custom '.$panjangCm.' x '.$lebarCm.' cm';
                    } elseif (isset($hargaUkuran[$ukuran])) {
                        [$panjangCm, $lebarCm] = array_map('floatval', explode('x', $ukuran));
                        $panjang = number_format($panjangCm / 100, 2, '.', '');
                        $lebar = number_format($lebarCm / 100, 2, '.', '');
                        $hargaSatuan = $hargaUkuran[$ukuran];
                        $labelUkuran = $panjangCm.' x '.$lebarCm.' cm';
                    } else {
                        throw ValidationException::withMessages(['rincian' => 'Pilih ukuran batu nisan yang tersedia.']);
                    }
                    $keterangan = trim(($keterangan ? $keterangan.' | ' : '').$labelUkuran);
                    $subtotalNisan = bcmul((string) $jumlah, $hargaSatuan, 2);
                } elseif ($layanan->cara_hitung === 'per_m2') {
                    if ($panjang === null || $lebar === null || (float) $panjang <= 0 || (float) $lebar <= 0) {
                        throw ValidationException::withMessages(['rincian' => "Ukuran panjang dan lebar wajib diisi (lebih dari nol) untuk layanan {$layanan->nama}."]);
                    }
                } else {
                    $panjang = null;
                    $lebar = null;
                }

                $biayaDesain = (string) ($baris['biaya_desain'] ?? '0');

                if ((float) $biayaDesain < 0) {
                    throw ValidationException::withMessages(['rincian' => 'Biaya desain tidak boleh negatif.']);
                }

                $subtotal = $subtotalNisan !== null
                    ? bcadd($subtotalNisan, $biayaDesain, 2)
                    : $layanan->hitungSubtotal($panjang, $lebar, $jumlah, $biayaDesain);

                RincianPesanan::create([
                    'id_pesanan' => $pesanan->id,
                    'id_layanan' => $layanan->id,
                    'keterangan' => $keterangan,
                    'panjang_m' => $panjang,
                    'lebar_m' => $lebar,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan, // snapshot harga saat transaksi
                    'biaya_desain' => $biayaDesain,
                    'jumlah_revisi' => max(0, (int) ($baris['jumlah_revisi'] ?? 0)),
                    'subtotal' => $subtotal,
                ]);

                $total = bcadd($total, $subtotal, 2);
            }

            $pesanan->forceFill(['total' => $total])->save();

            return $pesanan->refresh();
        });
    }

    private function selesaikanPelanggan(array $data): Pelanggan
    {
        if (! empty($data['id_pelanggan'])) {
            $pelanggan = Pelanggan::find($data['id_pelanggan']);

            if (! $pelanggan) {
                throw ValidationException::withMessages(['id_pelanggan' => 'Pelanggan tidak ditemukan.']);
            }

            return $pelanggan;
        }

        if (empty($data['pelanggan_baru']['nama'])) {
            throw ValidationException::withMessages(['id_pelanggan' => 'Pilih pelanggan lama atau isi data pelanggan baru.']);
        }

        return Pelanggan::create($data['pelanggan_baru']);
    }
}
