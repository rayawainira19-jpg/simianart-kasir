<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Services\LayananPesanan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** QA item 15-19 + 23: aturan DP 50%, pembayaran tidak melebihi sisa, pencatat, sinkron status. */
class PembayaranAturanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = Pengguna::where('peran', 'admin')->first();
        $this->owner = Pengguna::where('peran', 'owner')->first();
        $this->layanan = Layanan::first(); // Baliho per_m2 Rp 100.000
        $this->layananPembayaran = app(\App\Services\LayananPembayaran::class);
    }

    private function buatPesanan(bool $terpercaya = false): \App\Models\Pesanan
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'PT Contoh', 'jenis' => 'instansi', 'pelanggan_terpercaya' => $terpercaya,
        ]);

        $rincian = [[
            'id_layanan' => $this->layanan->id, 'jumlah' => 3,
            'panjang_m' => '2', 'lebar_m' => '2', 'biaya_desain' => '0', 'jumlah_revisi' => 0,
        ]]; // total 2×2×3×100.000 = 1.200.000

        return app(LayananPesanan::class)->simpan([
            'id_pelanggan' => $pelanggan->id,
            'waktu_pesan' => now(), 'waktu_ambil' => now()->addDays(2),
        ], $rincian, $this->admin);
    }

    private function dataBayar(string $nominal, string $metode = 'tunai'): array
    {
        return ['nominal' => $nominal, 'metode' => $metode, 'catatan' => null];
    }

    public function test_dp_kurang_dari_50_persen_ditolak_untuk_pelanggan_baru(): void
    {
        $pesanan = $this->buatPesanan(false);

        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('300000'))
            ->assertSessionHasErrors('nominal'); // 25% < 50%

        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertSame('belum', $pesanan->fresh()->status_bayar);
    }

    public function test_dp_50_persen_diterima(): void
    {
        $pesanan = $this->buatPesanan(false);

        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('600000')) // tepat 50%
            ->assertRedirect();

        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertSame('dp', $pesanan->fresh()->status_bayar);
    }

    public function test_pelanggan_terpercaya_bebas_aturan_dp_50(): void
    {
        $pesanan = $this->buatPesanan(true);

        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('200000', 'transfer'))
            ->assertRedirect();

        $this->assertSame('dp', $pesanan->fresh()->status_bayar);
    }

    public function test_pembayaran_tidak_boleh_melebihi_sisa_tagihan(): void
    {
        $pesanan = $this->buatPesanan(false); // total 1.200.000

        // DP 600.000 diterima
        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('600000'));

        // Coba bayar 700.000 padahal sisa 600.000 → ditolak
        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('700000', 'transfer'))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('pembayaran', 1);
    }

    public function test_pelunasan_mengubah_status_menjadi_lunas(): void
    {
        $pesanan = $this->buatPesanan(false);

        $this->actingAs($this->admin)->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('600000'));
        $this->actingAs($this->admin)->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('600000', 'qris'));

        $this->assertSame('lunas', $pesanan->fresh()->status_bayar);
        $this->assertSame('1200000.00', (string) $pesanan->fresh()->totalPembayaran());
    }

    public function test_pembayaran_tercatat_dengan_admin_yang_benar(): void
    {
        $pesanan = $this->buatPesanan(true);

        $this->actingAs($this->admin)->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('500000'));

        $bayar = Pembayaran::first();
        $this->assertSame($this->admin->id, $bayar->id_pengguna);
        $this->assertNotNull($bayar->waktu_bayar);
    }

    public function test_pesanan_sudah_lunas_tidak_bisa_dibayar_lagi(): void
    {
        $pesanan = $this->buatPesanan(true);
        $this->actingAs($this->admin)->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('1200000'));

        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), $this->dataBayar('100000'))
            ->assertSessionHasErrors('nominal');
    }

    public function test_status_pengerjaan_dapat_diperbarui(): void
    {
        $pesanan = $this->buatPesanan(true);

        $this->actingAs($this->admin)
            ->patch(route('pesanan.status', $pesanan), ['status_pengerjaan' => 'cetak'])
            ->assertRedirect();

        $this->assertSame('cetak', $pesanan->fresh()->status_pengerjaan);
    }

    public function test_status_pengerjaan_tidak_valid_ditolak(): void
    {
        $pesanan = $this->buatPesanan(true);

        $this->actingAs($this->admin)
            ->patch(route('pesanan.status', $pesanan), ['status_pengerjaan' => 'dikirim'])
            ->assertSessionHasErrors();
    }
}
