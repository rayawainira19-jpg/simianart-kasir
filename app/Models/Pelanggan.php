<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'no_telepon',
        'jenis',
        'pelanggan_terpercaya',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'pelanggan_terpercaya' => 'boolean',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pelanggan');
    }

    /** Nomor telepon dinormalisasi untuk tautan WhatsApp (format internasional tanpa tanda). */
    public function teleponWhatsApp(): ?string
    {
        if (empty($this->no_telepon)) {
            return null;
        }

        $angka = preg_replace('/\D+/', '', $this->no_telepon);

        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '62'.$angka;
        }

        return $angka;
    }
}
