<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananCrudTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $owner;
    protected Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->owner = Pengguna::where('peran', 'owner')->firstOrFail();
        $this->admin = Pengguna::where('peran', 'admin')->firstOrFail();
    }

    private function dataLayanan(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Cetak Brosur Uji', 'kategori' => 'lainnya', 'cara_hitung' => 'tetap',
            'satuan' => 'lembar', 'harga' => '2500', 'aktif' => '1',
        ], $ubah);
    }

    public function test_owner_dapat_melihat_daftar_dan_mencari_layanan(): void
    {
        $this->actingAs($this->owner)->get(route('layanan.index', ['q' => 'Baliho']))
            ->assertOk()->assertSee('Baliho')->assertDontSee('Decal Stiker');
    }

    public function test_owner_dapat_membuka_form_tambah(): void
    {
        $this->actingAs($this->owner)->get(route('layanan.create'))->assertOk()->assertSee('Tambah Layanan');
    }

    public function test_owner_dapat_menyimpan_layanan_baru(): void
    {
        $this->actingAs($this->owner)->post(route('layanan.store'), $this->dataLayanan())
            ->assertRedirect(route('layanan.index'))->assertSessionHas('sukses');
        $this->assertDatabaseHas('layanan', ['nama' => 'Cetak Brosur Uji', 'satuan' => 'lembar', 'aktif' => 1]);
    }

    public function test_nama_wajib_diisi(): void
    {
        $this->actingAs($this->owner)->from(route('layanan.create'))
            ->post(route('layanan.store'), $this->dataLayanan(['nama' => '']))
            ->assertRedirect(route('layanan.create'))->assertSessionHasErrors('nama');
    }

    public function test_harga_harus_berupa_angka_positif(): void
    {
        $this->actingAs($this->owner)->post(route('layanan.store'), $this->dataLayanan(['harga' => 'dua ribu']))
            ->assertSessionHasErrors('harga');
        $this->actingAs($this->owner)->post(route('layanan.store'), $this->dataLayanan(['nama' => 'Harga Nol', 'harga' => '0']))
            ->assertSessionHasErrors('harga');
    }

    public function test_nama_layanan_tidak_boleh_duplikat(): void
    {
        $this->actingAs($this->owner)->post(route('layanan.store'), $this->dataLayanan(['nama' => 'Baliho']))
            ->assertSessionHasErrors('nama');
    }

    public function test_update_mengabaikan_nama_sendiri_tetapi_menolak_duplikat_lain(): void
    {
        $layanan = Layanan::where('nama', 'Baliho')->firstOrFail();
        $this->actingAs($this->owner)->put(route('layanan.update', $layanan), [
            'nama' => 'Baliho', 'kategori' => 'baliho', 'cara_hitung' => 'per_m2', 'harga' => '125000', 'aktif' => '1',
        ])->assertRedirect(route('layanan.index'));
        $this->actingAs($this->owner)->put(route('layanan.update', $layanan), [
            'nama' => 'Decal Stiker', 'kategori' => 'baliho', 'cara_hitung' => 'per_m2', 'harga' => '125000', 'aktif' => '1',
        ])->assertSessionHasErrors('nama');
    }

    public function test_owner_dapat_menghapus_layanan_yang_belum_dipakai(): void
    {
        $layanan = Layanan::create($this->dataLayanan());
        $this->actingAs($this->owner)->delete(route('layanan.destroy', $layanan))
            ->assertRedirect(route('layanan.index'))->assertSessionHas('sukses');
        $this->assertDatabaseMissing('layanan', ['id' => $layanan->id]);
    }

    public function test_staff_admin_tidak_dapat_mengelola_master_layanan(): void
    {
        $layanan = Layanan::where('nama', 'Baliho')->firstOrFail();
        $this->actingAs($this->admin)->delete(route('layanan.destroy', $layanan))->assertForbidden();
        $this->assertDatabaseHas('layanan', ['id' => $layanan->id]);
    }

    public function test_pengunjung_tanpa_login_diarahkan_ke_login(): void
    {
        $this->get(route('layanan.index'))->assertRedirect('/login');
    }
}
