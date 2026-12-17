<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Pesanan extends Model
{
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    public const STATUS_PENGERJAAN = ['baru', 'desain', 'cetak', 'siap', 'selesai', 'batal'];
    public const STATUS_BAYAR = ['belum', 'dp', 'lunas'];

    protected $table = 'pesanan';

    protected $fillable = [
        'kode',
        'id_pelanggan',
        'id_pengguna',
        'id_petugas_invoice',
        'id_desainer',
        'waktu_pesan',
        'waktu_ambil',
        'status_pengerjaan',
        'status_bayar',
        'total',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pesan' => 'datetime',
            'waktu_ambil' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function petugasInvoice(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_petugas_invoice');
    }

    public function desainer(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_desainer');
    }

    public function rincian(): HasMany
    {
        return $this->hasMany(RincianPesanan::class, 'id_pesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan');
    }

    public function totalPembayaran(): string
    {
        // bcadd menormalisasi hasil sum SQLite/MySQL ke dua desimal
        return bcadd('0', (string) $this->pembayaran()->sum('nominal'), 2);
    }

    public function sisaTagihan(): string
    {
        $sisa = bcsub($this->total, $this->totalPembayaran(), 2);

        return (string) max(0, (float) $sisa);
    }

    /** Pencarian pesanan untuk modul tagihan (kode pesanan atau nama pelanggan). */
    public function cocokCarian(string $q): bool
    {
        return str_contains(strtolower($this->kode), strtolower($q))
            || str_contains(strtolower($this->pelanggan?->nama ?? ''), strtolower($q));
    }

    /** Format kode pesanan: SA-YYYYMMDD-NNNN (berurutan per hari, unik). */
    public static function buatKode(Carbon $waktuPesan): string
    {
        $awalan = 'SA-'.$waktuPesan->format('Ymd').'-';

        for ($i = 0; $i < 50; $i++) {
            $urutan = self::where('kode', 'like', $awalan.'%')->count() + 1;
            $kode = $awalan.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);

            if (self::where('kode', $kode)->doesntExist()) {
                return $kode;
            }
        }

        return $awalan.bin2hex(random_bytes(2)).strtoupper(dechex(time() % 4096));
    }
}
