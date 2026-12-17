<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Mencatat pembayaran dengan validasi aturan DP dan sinkronisasi status_bayar.
 * Riwayat pembayaran tidak pernah ditimpa atau dihapus (lihat FSD FK-06, KS-09).
 */
class LayananPembayaran
{
    public const DP_MINIMAL_PELANGGAN_BARU = '0.50';

    public function catat(Pesanan $pesanan, array $data, Pengguna $pencatat): Pembayaran
    {
        return DB::transaction(function () use ($pesanan, $data, $pencatat) {
            $terkunci = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            $terkunci->load('pelanggan');

            $sudahDibayar = (string) $terkunci->pembayaran()->sum('nominal');
            $sisa = bcsub($terkunci->total, $sudahDibayar, 2);
            $nominal = (string) $data['nominal'];

            if (bccomp($nominal, '0', 2) <= 0) {
                throw ValidationException::withMessages(['nominal' => 'Nominal pembayaran harus lebih dari nol.']);
            }

            if (bccomp($sisa, '0', 2) <= 0) {
                throw ValidationException::withMessages(['nominal' => 'Pesanan ini sudah lunas; tidak ada sisa tagihan.']);
            }

            if (bccomp($nominal, $sisa, 2) > 0) {
                throw ValidationException::withMessages(['nominal' => 'Pembayaran tidak boleh melebihi sisa tagihan ('.$this->formatRp($sisa).').']);
            }

            $pembayaranPertama = bccomp($sudahDibayar, '0', 2) === 0;

            if ($pembayaranPertama && ! $terkunci->pelanggan->pelanggan_terpercaya) {
                $minimal = bcmul($terkunci->total, self::DP_MINIMAL_PELANGGAN_BARU, 2);

                if (bccomp($nominal, $minimal, 2) < 0) {
                    throw ValidationException::withMessages(['nominal' => 'Pelanggan baru wajib DP minimal 50% ('.$this->formatRp($minimal).').']);
                }
            }

            $pembayaran = Pembayaran::create([
                'id_pesanan' => $terkunci->id,
                'id_pengguna' => $pencatat->id,
                'nominal' => $nominal,
                'metode' => $data['metode'],
                'waktu_bayar' => $data['waktu_bayar'] ?? now(),
                'catatan' => $data['catatan'] ?? null,
            ]);

            $this->sinkronStatusBayar($terkunci);

            // Jejak audit aktivitas penting (log terlindungi, bukan tabel baru di luar ERD)
            Log::notice('pembayaran.dicatat', [
                'pembayaran_id' => $pembayaran->id,
                'pesanan' => $terkunci->kode,
                'nominal' => $nominal,
                'metode' => $pembayaran->metode,
                'dicatat_oleh' => $pencatat->nama_pengguna,
                'waktu' => $pembayaran->waktu_bayar->toIso8601String(),
            ]);

            return $pembayaran;
        });
    }

    /** status_bayar selalu dihitung ulang dari pembayaran valid (belum / dp / lunas). */
    public function sinkronStatusBayar(Pesanan $pesanan): void
    {
        $sudahDibayar = (string) $pesanan->pembayaran()->sum('nominal');

        $status = 'belum';

        if (bccomp($sudahDibayar, '0', 2) > 0) {
            $status = bccomp($sudahDibayar, $pesanan->total, 2) >= 0 ? 'lunas' : 'dp';
        }

        if ($pesanan->status_bayar !== $status) {
            $pesanan->forceFill(['status_bayar' => $status])->save();
        }
    }

    private function formatRp(string $angka): string
    {
        return 'Rp '.number_format((float) $angka, 0, ',', '.');
    }
}
