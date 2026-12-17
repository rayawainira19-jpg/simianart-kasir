<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** QA item 1-4: login Owner, login Admin, sandi salah, akun nonaktif; plus rate limit. */
class AuthentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_login_tampil_untuk_tamu(): void
    {
        $this->get('/login')->assertOk()->assertSee('Simian Art Digital Printing');
    }

    public function test_owner_dapat_login(): void
    {
        $respon = $this->post(route('login.proses'), [
            'nama_pengguna' => 'owner',
            'kata_sandi' => 'simianowner123',
        ]);

        $respon->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs(Pengguna::where('nama_pengguna', 'owner')->first());
    }

    public function test_admin_dapat_login(): void
    {
        $this->post(route('login.proses'), [
            'nama_pengguna' => 'admin',
            'kata_sandi' => 'simianadmin123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs(Pengguna::where('nama_pengguna', 'admin')->first());
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        $this->post(route('login.proses'), [
            'nama_pengguna' => 'admin',
            'kata_sandi' => 'sandisalah123',
        ])->assertSessionHasErrors();

        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_dapat_login(): void
    {
        Pengguna::where('nama_pengguna', 'admin')->update(['aktif' => false]);

        $this->post(route('login.proses'), [
            'nama_pengguna' => 'admin',
            'kata_sandi' => 'simianadmin123',
        ])->assertSessionHasErrors(['nama_pengguna']);

        $this->assertGuest();
    }

    public function test_percobaan_gagal_dibatasi(): void
    {
        foreach (range(1, 6) as $i) {
            $respon = $this->post(route('login.proses'), [
                'nama_pengguna' => 'admin',
                'kata_sandi' => 'sandisalah'.$i,
            ]);
        }

        $respon->assertSessionHasErrors('nama_pengguna');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan',
            session('errors')->first('nama_pengguna')
        );
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/pesanan')->assertRedirect('/login');
    }

    public function test_logout_menghapus_sesi(): void
    {
        $this->actingAs(Pengguna::where('peran', 'owner')->first());
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
