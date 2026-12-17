<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    public const KATEGORI = ['baliho', 'stiker', 'nisan', 'stempel', 'lainnya'];
    public const SATUAN = ['m²', 'pcs', 'lembar', 'unit', 'cm'];

    protected $table = 'layanan';

    protected $fillable = [
        'nama',
        'kategori',
        'cara_hitung',
        'satuan',
        'harga',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'aktif' => 'boolean',
        ];
    }

    public function rincianPesanan(): HasMany
    {
        return $this->hasMany(RincianPesanan::class, 'id_layanan');
    }

    /**
     * Hitung subtotal satu rincian di sisi server (sumber kebenaran: kolom cara_hitung dan harga di database).
     * Biaya revisi desain (revisi keempat dan seterusnya berbayar) dicatat admin ke dalam biaya_desain.
     */
    public function hitungSubtotal(?string $panjang, ?string $lebar, int $jumlah, string $biayaDesain): string
    {
        $biaya = bccomp($biayaDesain, '0', 2) < 0 ? '0.00' : $biayaDesain;

        if ($this->cara_hitung === 'per_m2') {
            $luas = bcmul($panjang, $lebar, 2);

            return (string) bcadd(bcmul(bcmul($luas, (string) $jumlah, 2), $this->harga, 2), $biaya, 2);
        }

        return (string) bcadd(bcmul((string) $jumlah, $this->harga, 2), $biaya, 2);
    }
}
