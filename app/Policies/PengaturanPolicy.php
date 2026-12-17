<?php

namespace App\Policies;

use App\Models\Pengaturan;
use App\Models\Pengguna;

class PengaturanPolicy
{
    public function view(Pengguna $pengguna, Pengaturan $pengaturan = null): bool
    {
        return $pengguna->isOwner();
    }

    public function update(Pengguna $pengguna): bool
    {
        return $pengguna->isOwner();
    }
}
