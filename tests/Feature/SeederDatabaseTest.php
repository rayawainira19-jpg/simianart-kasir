<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_menyediakan_dua_akun_dan_minimal_sepuluh_layanan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('pengguna', 2);
        $this->assertGreaterThanOrEqual(10, Layanan::count());
        $this->assertDatabaseHas('pengguna', ['nama_pengguna' => 'owner', 'peran' => 'owner']);
        $this->assertDatabaseHas('pengguna', ['nama_pengguna' => 'admin', 'peran' => 'admin']);
    }
}
