<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pengguna;
use App\Services\LayananPesanan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** QA item 20-24: status, invoice, tagihan, laporan sesuai pembayaran, format Rp. */
class LaporanTagihanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = Pengguna::where('peran', 'admin')->first();
        $this->owner = Pengguna::where('peran', 'owner')->first();
    }

    private function buatPesananDibayar(string $nominal, string $metode = 'tunai'): \App\Models\Pesanan
    {
        $layanan = Layanan::first();
        // Pelanggan terpercaya agar pembayaran < 50% tidak ditolak aturan DP (itu test di PembayaranAturanTest)
        $pelanggan = Pelanggan::create(['nama' => 'Event Kota', 'jenis' => 'event', 'no_telepon' => '081234567890', 'pelanggan_terpercaya' => true]);

        $rincian = [[
            'id_layanan' => $layanan->id, 'jumlah' => 1,
            'panjang_m' => '2', 'lebar_m' => '3', 'biaya_desain' => '0', 'jumlah_revisi' => 0,
        ]]; // total 600.000

        $pesanan = app(LayananPesanan::class)->simpan([
            'id_pelanggan' => $pelanggan->id,
            'waktu_pesan' => now(), 'waktu_ambil' => now()->addDays(2),
        ], $rincian, $this->admin);

        $this->actingAs($this->admin)
            ->post(route('pembayaran.simpan', $pesanan), ['nominal' => $nominal, 'metode' => $metode]);

        return $pesanan->fresh();
    }

    public function test_tagihan_hanya_menampilkan_sisa_lebih_dari_nol(): void
    {
        $dp = $this->buatPesananDibayar('200000');  // sisa 400.000 → tampil
        $lunas = $this->buatPesananDibayar('600000'); // sisa 0 → tidak tampil

        $respon = $this->actingAs($this->admin)->get(route('tagihan.index'))
            ->assertOk()
            ->assertSee($dp->kode)
            ->assertDontSee($lunas->kode)
            ->assertSee('Rp 400.000')
            ->assertSee('wa.me'); // tombol pengingat WhatsApp manual
    }

    public function test_invoice_menampilkan_data_dari_database(): void
    {
        $pesanan = $this->buatPesananDibayar('200000', 'transfer');

        $this->actingAs($this->admin)->get(route('invoice.show', $pesanan))
            ->assertOk()
            ->assertSee('INVOICE')
            ->assertSee('INV-'.str_replace('-', '', $pesanan->kode))
            ->assertSee('Event Kota')
            ->assertSee('Rp 600.000')
            ->assertSee('Rp 200.000')
            ->assertSee('Rp 400.000')
            ->assertSee('SIMIAN ART DIGITAL PRINTING')
            ->assertSee('Transfer');
    }

    public function test_laporan_harian_pemasukan_dihitung_dari_pembayaran(): void
    {
        $this->buatPesananDibayar('200000'); // pesanan total 600.000, masuk 200.000
        $tanggal = now()->toDateString();

        $respon = $this->actingAs($this->owner)->get(route('laporan.index', ['jenis' => 'harian', 'tanggal' => $tanggal]))
            ->assertOk()
            ->assertSee('Rp 200.000'); // uang masuk, bukan nilai pesanan 600.000
    }

    public function test_admin_tidak_bisa_akses_laporan_tahunan(): void
    {
        $this->buatPesananDibayar('200000');

        $this->actingAs($this->admin)
            ->get(route('laporan.index', ['jenis' => 'tahunan']))
            ->assertOk()
            ->assertSee('Laporan Harian'); // dipaksa balik ke harian
    }

    public function test_admin_bisa_melihat_rekap_bulanan(): void
    {
        $this->actingAs($this->admin)
            ->get(route('laporan.index', ['jenis' => 'bulanan']))
            ->assertOk()->assertSee('Laporan Bulanan');
    }

    public function test_laporan_mingguan_dan_tahunan_milik_owner(): void
    {
        $this->buatPesananDibayar('200000');

        $this->actingAs($this->owner)
            ->get(route('laporan.index', ['jenis' => 'mingguan']))->assertOk()->assertSee('Pemasukan Per Hari');

        $this->actingAs($this->owner)
            ->get(route('laporan.index', ['jenis' => 'tahunan']))->assertOk()->assertSee('Pemasukan Per Bulan');
    }

    public function test_pesanan_batal_tidak_masuk_tagihan(): void
    {
        $pesanan = $this->buatPesananDibayar('100000');
        $pesanan->update(['status_pengerjaan' => 'batal']);

        $this->actingAs($this->admin)->get(route('tagihan.index'))
            ->assertOk()
            ->assertDontSee($pesanan->kode);
    }
}
