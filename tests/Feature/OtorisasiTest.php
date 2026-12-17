<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** QA item 5-6: Admin tidak dapat membuka pengaturan/harga Owner; Owner dapat kelola. */
class OtorisasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->owner = Pengguna::where('peran', 'owner')->first();
        $this->admin = Pengguna::where('peran', 'admin')->first();
    }

    public function test_admin_ditolak_dari_halaman_owner(): void
    {
        foreach ([route('layanan.index'), route('pengguna.index'), route('pengaturan.edit'), route('promo.index')] as $url) {
            $this->actingAs($this->admin)->get($url)->assertForbidden();
        }
    }

    public function test_admin_ditolak_mengubah_harga_layanan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('layanan.store'), ['nama' => 'Baliho Tester', 'kategori' => 'baliho', 'cara_hitung' => 'per_m2', 'harga' => 50000])
            ->assertForbidden();

        $this->assertDatabaseCount('layanan', 11); // hanya seeder
    }

    public function test_admin_ditolak_membuat_akun(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pengguna.store'), [
                'nama' => 'Admin Lain', 'nama_pengguna' => 'admin2', 'kata_sandi' => 'sandipanjang', 'peran' => 'admin',
            ])->assertForbidden();

        $this->assertDatabaseCount('pengguna', 2);
    }

    public function test_owner_dapat_membuka_halaman_owner(): void
    {
        foreach ([route('layanan.index'), route('pengguna.index'), route('pengaturan.edit'), route('promo.index')] as $url) {
            $this->actingAs($this->owner)->get($url)->assertOk();
        }
    }

    public function test_owner_dapat_membuat_akun_admin(): void
    {
        $this->actingAs($this->owner)
            ->post(route('pengguna.store'), [
                'nama' => 'Admin Dua', 'nama_pengguna' => 'admin2', 'kata_sandi' => 'sandipanjang', 'peran' => 'admin', 'aktif' => 1,
            ])->assertRedirect(route('pengguna.index'));

        $this->assertDatabaseHas('pengguna', ['nama_pengguna' => 'admin2', 'peran' => 'admin']);
    }

    public function test_owner_dapat_mengubah_harga_layanan(): void
    {
        $this->actingAs($this->owner)
            ->put(route('layanan.update', 1), ['nama' => 'Baliho', 'kategori' => 'baliho', 'cara_hitung' => 'per_m2', 'harga' => 125000, 'aktif' => 1])
            ->assertRedirect(route('layanan.index'));

        $this->assertDatabaseHas('layanan', ['id' => 1, 'harga' => '125000.00']);
    }

    public function test_admin_bisa_akses_modul_kasir(): void
    {
        foreach ([route('dashboard'), route('pesanan.index'), route('tagihan.index'), route('pelanggan.index'), route('laporan.index')] as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }
}
