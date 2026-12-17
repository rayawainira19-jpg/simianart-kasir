<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_beranda_dapat_diakses_tanpa_login(): void
    {
        $this->get('/')->assertOk()->assertSee('SIMIAN ART DIGITAL PRINTING')->assertSee('Baliho & Banner');
    }

    public function test_profil_dapat_diakses_tanpa_login(): void
    {
        $this->get('/profil')->assertOk()->assertSee('Profil usaha')->assertSee('Stiker & Decal');
    }
}
