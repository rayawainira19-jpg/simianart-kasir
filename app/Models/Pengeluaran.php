<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $fillable = [
        'id_pengguna', 'waktu_pengeluaran', 'kategori', 'uraian',
        'nominal', 'sumber_dana', 'metode_pembayaran', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pengeluaran' => 'datetime',
            'nominal' => 'decimal:2',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }
}
