<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'isi',
    ];

    /** Ambil satu nilai pengaturan; dipakai invoice dan identitas usaha. */
    public static function ambil(string $kunci, ?string $default = null): ?string
    {
        $baris = static::query()->where('kunci', $kunci)->first();

        return $baris?->isi ?? $default;
    }

    public static function simpan(string $kunci, ?string $isi): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['isi' => $isi]);
    }
}
