<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RincianPesanan extends Model
{
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $table = 'rincian_pesanan';

    protected $fillable = [
        'id_pesanan',
        'id_layanan',
        'keterangan',
        'panjang_m',
        'lebar_m',
        'jumlah',
        'harga_satuan',
        'biaya_desain',
        'jumlah_revisi',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'panjang_m' => 'decimal:2',
            'lebar_m' => 'decimal:2',
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'biaya_desain' => 'decimal:2',
            'jumlah_revisi' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'id_layanan');
    }
}
