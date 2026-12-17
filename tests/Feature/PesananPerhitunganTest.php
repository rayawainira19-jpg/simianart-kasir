<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Pengguna;
use App\Services\LayananPesanan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** QA item 9-14 + validasi pesanan: pelanggan, pesanan, kode unik, perhitungan per_m2 dan tetap. */
class PesananPerhitunganTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = Pengguna::where('peran', 'admin')->first();
        $this->layanan = Layanan::first();
    }

    private function buatRincian(array $perubahan = []): array
    {
        return [array_merge([
            'id_layanan' => $this->layanan->id,
            'jumlah' => 1,
            'panjang_m' => '3',
            'lebar_m' => '2',
            'biaya_desain' => '0',
            'jumlah_revisi' => 0,
            'keterangan' => null,
        ], $perubahan)];
    }

    private function dataPesanan(array $rincian, array $perubahan = []): array
    {
        return array_merge([
            'id_pelanggan' => Pelanggan::create([
                'nama' => 'Toko Maju', 'jenis' => 'instansi', 'no_telepon' => '081234567890',
            ])->id,
            'waktu_pesan' => now()->format('Y-m-d H:i:s'),
            'waktu_ambil' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'catatan' => null,
        ], $perubahan);
    }

    public function test_admin_dapat_membuat_pelanggan_lewat_form(): void
    {
        $respon = $this->actingAs($this->admin)->post(route('pelanggan.store'), [
            'nama' => 'Pelanggan Walk-in', 'no_telepon' => '081200000001', 'jenis' => 'perorangan',
        ]);

        $respon->assertRedirect(route('pelanggan.index'));
        $this->assertDatabaseHas('pelanggan', ['nama' => 'Pelanggan Walk-in']);
    }

    public function test_perhitungan_per_m2_benar(): void
    {
        // 3 m × 2 m = 6 m²; 6 × 2 qty × Rp 100.000 + Rp 50.000 = Rp 1.250.000
        $rincian = $this->buatRincian(['jumlah' => 2, 'biaya_desain' => '50000']);

        $pesanan = app(LayananPesanan::class)->simpan(
            $this->dataPesanan($rincian), $rincian, $this->admin
        );

        $this->assertSame('1250000.00', $pesanan->total);
        $this->assertSame('100000.00', (string) $pesanan->rincian()->first()->harga_satuan);
    }

    public function test_perhitungan_tetap_benar(): void
    {
        // Layanan stempel harga tetap Rp 55.000; 2 qty + Rp 5.000 desain = Rp 115.000
        $stempel = Layanan::where('kategori', 'stempel')->first();
        $rincian = [['id_layanan' => $stempel->id, 'jumlah' => 2, 'biaya_desain' => '5000', 'jumlah_revisi' => 0]];

        $pesanan = app(LayananPesanan::class)->simpan(
            $this->dataPesanan($rincian), $rincian, $this->admin
        );

        $this->assertSame('115000.00', $pesanan->total);
        $this->assertNull($pesanan->rincian()->first()->panjang_m);
    }

    public function test_harga_batu_nisan_mengikuti_ukuran_standar(): void
    {
        $nisan = Layanan::where('kategori', 'nisan')->first();
        $rincian = [['id_layanan' => $nisan->id, 'jumlah' => 1, 'ukuran_nisan' => '30x40', 'biaya_desain' => '0']];
        $pesanan = app(LayananPesanan::class)->simpan($this->dataPesanan($rincian), $rincian, $this->admin);

        $this->assertSame('600000.00', $pesanan->total);
        $this->assertSame('600000.00', (string) $pesanan->rincian()->first()->harga_satuan);
        $this->assertStringContainsString('30 x 40 cm', $pesanan->rincian()->first()->keterangan);
    }

    public function test_batu_nisan_custom_menggunakan_ukuran_dan_harga_manual(): void
    {
        $nisan = Layanan::where('kategori', 'nisan')->first();
        $rincian = [['id_layanan' => $nisan->id, 'jumlah' => 2, 'ukuran_nisan' => 'custom', 'panjang_custom_cm' => 35, 'lebar_custom_cm' => 45, 'harga_nisan_manual' => 750000, 'biaya_desain' => '0']];
        $pesanan = app(LayananPesanan::class)->simpan($this->dataPesanan($rincian), $rincian, $this->admin);

        $this->assertSame('1500000.00', $pesanan->total);
        $this->assertSame('750000.00', (string) $pesanan->rincian()->first()->harga_satuan);
        $this->assertSame('0.35', (string) $pesanan->rincian()->first()->panjang_m);
        $this->assertSame('0.45', (string) $pesanan->rincian()->first()->lebar_m);
    }

    public function test_kode_pesanan_unik_dan_berformat(): void
    {
        $rincian = $this->buatRincian();
        $layanan = app(LayananPesanan::class);

        $pertama = $layanan->simpan($this->dataPesanan($rincian), $rincian, $this->admin);
        $kedua = $layanan->simpan($this->dataPesanan($rincian), $rincian, $this->admin);

        $this->assertNotSame($pertama->kode, $kedua->kode);
        $this->assertMatchesRegularExpression('/^SA-\d{8}-\d{4}$/', $pertama->kode);
        $this->assertDatabaseCount('pesanan', 2);
    }

    public function test_rincian_tersimpan_dengan_snapshot_harga(): void
    {
        $rincian = $this->buatRincian();
        $pesanan = app(LayananPesanan::class)->simpan($this->dataPesanan($rincian), $rincian, $this->admin);

        // Harga layanan berubah setelah transaksi: pesanan lama tidak boleh ikut berubah (FSD).
        $this->layanan->update(['harga' => 150000]);

        $this->assertSame('100000.00', (string) $pesanan->rincian()->first()->harga_satuan);
        $this->assertSame('600000.00', (string) $pesanan->fresh()->total);
    }

    public function test_per_m2_tanpa_ukuran_ditolak(): void
    {
        $rincian = $this->buatRincian(['panjang_m' => null, 'lebar_m' => null]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        app(LayananPesanan::class)->simpan($this->dataPesanan($rincian), $rincian, $this->admin);
    }

    public function test_jumlah_nol_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pesanan.store'), [
                'id_pelanggan' => Pelanggan::create(['nama' => 'X', 'jenis' => 'perorangan'])->id,
                'waktu_ambil' => now()->addDay()->format('Y-m-d\TH:i'),
                'rincian' => [['id_layanan' => $this->layanan->id, 'jumlah' => 0, 'panjang_m' => 2, 'lebar_m' => 2]],
            ])->assertSessionHasErrors('rincian.0.jumlah');
    }

    public function test_waktu_ambil_sebelum_waktu_pesan_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pesanan.store'), [
                'id_pelanggan' => Pelanggan::create(['nama' => 'Y', 'jenis' => 'perorangan'])->id,
                'waktu_pesan' => now()->format('Y-m-d\TH:i'),
                'waktu_ambil' => now()->subDay()->format('Y-m-d\TH:i'),
                'rincian' => [['id_layanan' => $this->layanan->id, 'jumlah' => 1, 'panjang_m' => 2, 'lebar_m' => 2]],
            ])->assertSessionHasErrors('waktu_ambil');
    }

    public function test_layanan_nonaktif_ditolak(): void
    {
        $layanan = Layanan::first();
        $layanan->update(['aktif' => false]);

        $rincian = [['id_layanan' => $layanan->id, 'jumlah' => 1, 'panjang_m' => 2, 'lebar_m' => 2]];

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        app(LayananPesanan::class)->simpan($this->dataPesanan($rincian), $rincian, $this->admin);
    }

    public function test_pelanggan_baru_dapat_dibuat_dari_form_pesanan(): void
    {
        $respon = $this->actingAs($this->admin)->post(route('pesanan.store'), [
            'mode_pelanggan' => 'baru',
            'pelanggan_baru' => ['nama' => 'Budi Baru', 'jenis' => 'perorangan', 'no_telepon' => '081111222333'],
            'waktu_ambil' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'rincian' => [['id_layanan' => $this->layanan->id, 'jumlah' => 1, 'panjang_m' => 2, 'lebar_m' => 3]],
        ]);

        $respon->assertRedirect();
        $this->assertDatabaseHas('pelanggan', ['nama' => 'Budi Baru']);
        $this->assertDatabaseCount('pesanan', 1);
    }
}
