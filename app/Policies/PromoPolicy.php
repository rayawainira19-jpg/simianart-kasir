<?php

namespace App\Policies;

use App\Models\Pengguna;
use App\Models\Promo;

class PromoPolicy
{
    public function viewAny(Pengguna $pengguna): bool
    {
        return $pengguna->isOwner();
    }

    public function create(Pengguna $pengguna): bool
    {
        return $pengguna->isOwner();
    }

    public function update(Pengguna $pengguna, Promo $promo): bool
    {
        return $pengguna->isOwner();
    }
}
