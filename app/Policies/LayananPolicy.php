<?php

namespace App\Policies;

use App\Models\Layanan;
use App\Models\Pengguna;

class LayananPolicy
{
    public function viewAny(Pengguna $pengguna): bool { return $pengguna->isOwner(); }
    public function create(Pengguna $pengguna): bool { return $pengguna->isOwner(); }
    public function update(Pengguna $pengguna, Layanan $layanan): bool { return $pengguna->isOwner(); }
    public function delete(Pengguna $pengguna, Layanan $layanan): bool { return $pengguna->isOwner(); }
}
