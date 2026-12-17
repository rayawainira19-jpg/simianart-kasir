<?php

namespace App\Policies;

use App\Models\Pengguna;

class PenggunaPolicy
{
    public function viewAny(Pengguna $pengguna): bool
    {
        return $pengguna->isOwner();
    }

    public function create(Pengguna $pengguna): bool
    {
        return $pengguna->isOwner();
    }

    public function update(Pengguna $pengguna, Pengguna $target = null): bool
    {
        return $pengguna->isOwner();
    }
}
