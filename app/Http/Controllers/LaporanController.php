<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Support\TulisXlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Laporan pemasukan. Pemasukan dihitung dari pembayaran (waktu_bayar),
     * BUKAN dari nilai pesanan (FSD FK-09; KS-10). Admin dapat melihat laporan harian, mingguan, dan bulanan.
     */
    public function index(Request $request): View
    {
        $jenis = $request->validate([
            'jenis' => ['nullable', Rule::in(['harian', 'mingguan', 'bulanan', 'tahunan'])],
            'tanggal' => ['nullable', 'date'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2999'],
        ])['jenis'] ?? 'harian';

        if (! $request->user()->isOwner() && $jenis === 'tahunan') {
            $jenis = 'harian'; // laporan tahunan khusus Owner
        }

        return match ($jenis) {
            'mingguan' => $this->mingguan($request),
            'bulanan' => $this->bulanan($request),
            'tahunan' => $this->tahunan($request),
            default => $this->harian($request),
        };
    }

    private function harian(Request $request): View
    {
        $tanggal = Carbon::parse($request->query('tanggal', now()->toDateString()))->startOfDay();
        $data = $this->periode($tanggal->copy(), $tanggal->copy()->endOfDay());

        return view('laporan.harian', [
            'jenis' => 'harian',
            'tanggal' => $tanggal,
            'rincianTransaksi' => $data['transaksi'],
            'nilaiPesanan' => $data['nilaiPesanan'],
            'uangMasuk' => $data['uangMasuk'],
            'tagihan' => $data['tagihan'],
        ]);
    }

    private function mingguan(Request $request): View
    {
        $tanggal = Carbon::parse($request->query('tanggal', now()->toDateString()));
        $awal = $tanggal->copy()->startOfWeek()->startOfDay();
        $akhir = $tanggal->copy()->endOfWeek()->endOfDay();
        $data = $this->periode($awal, $akhir);

        $perHari = [];
        for ($hari = $awal->copy(); $hari->lte($akhir); $hari->addDay()) {
            $perHari[] = [
                'label' => $hari->isoFormat('dddd, DD MMM'),
                'nilai' => (float) Pembayaran::whereBetween('waktu_bayar', [$hari->copy()->startOfDay(), $hari->copy()->endOfDay()])->sum('nominal'),
            ];
        }

        return view('laporan.mingguan', [
            'jenis' => 'mingguan',
            'tanggal' => $tanggal,
            'awal' => $awal,
            'akhir' => $akhir,
            'perHari' => $perHari,
            'nilaiPesanan' => $data['nilaiPesanan'],
            'uangMasuk' => $data['uangMasuk'],
            'tagihan' => $data['tagihan'],
        ]);
    }

    private function bulanan(Request $request): View
    {
        $tanggal = Carbon::parse($request->query('tanggal', now()->toDateString()));
        $awal = $tanggal->copy()->startOfMonth()->startOfDay();
        $akhir = $tanggal->copy()->endOfMonth()->endOfDay();
        $data = $this->periode($awal, $akhir);
        $perHari = [];
        for ($hari = $awal->copy(); $hari->lte($akhir); $hari->addDay()) {
            $perHari[] = [
                'label' => $hari->isoFormat('dddd, DD MMM'),
                'nilai' => (float) Pembayaran::whereBetween('waktu_bayar', [$hari->copy()->startOfDay(), $hari->copy()->endOfDay()])->sum('nominal'),
            ];
        }

        return view('laporan.mingguan', [
            'jenis' => 'bulanan', 'tanggal' => $tanggal, 'awal' => $awal, 'akhir' => $akhir,
            'perHari' => $perHari, 'nilaiPesanan' => $data['nilaiPesanan'],
            'uangMasuk' => $data['uangMasuk'], 'tagihan' => $data['tagihan'],
        ]);
    }

    private function tahunan(Request $request): View
    {
        $tahun = (int) $request->query('tahun', now()->year);
        $awal = Carbon::create($tahun, 1, 1)->startOfDay();
        $akhir = Carbon::create($tahun, 12, 31)->endOfDay();
        $data = $this->periode($awal, $akhir);

        $perBulan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $awalBulan = Carbon::create($tahun, $bulan, 1)->startOfDay();
            $akhirBulan = $awalBulan->copy()->endOfMonth()->endOfDay();
            $perBulan[] = [
                'label' => $awalBulan->isoFormat('MMMM'),
                'nilai' => (float) Pembayaran::whereBetween('waktu_bayar', [$awalBulan, $akhirBulan])->sum('nominal'),
            ];
        }

        return view('laporan.tahunan', [
            'jenis' => 'tahunan',
            'tahun' => $tahun,
            'perBulan' => $perBulan,
            'nilaiPesanan' => $data['nilaiPesanan'],
            'uangMasuk' => $data['uangMasuk'],
            'tagihan' => $data['tagihan'],
        ]);
    }

    /** Ekspor rekap harian, mingguan, atau bulanan dalam format Excel. */
    public function excelPeriode(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(['harian', 'mingguan', 'bulanan'])],
            'tanggal' => ['required', 'date'],
        ]);
        $tanggal = Carbon::parse($data['tanggal']);
        [$awal, $akhir] = match ($data['jenis']) {
            'harian' => [$tanggal->copy()->startOfDay(), $tanggal->copy()->endOfDay()],
            'mingguan' => [$tanggal->copy()->startOfWeek()->startOfDay(), $tanggal->copy()->endOfWeek()->endOfDay()],
            default => [$tanggal->copy()->startOfMonth()->startOfDay(), $tanggal->copy()->endOfMonth()->endOfDay()],
        };

        $pembayaran = Pembayaran::with(['pesanan.pelanggan', 'pengguna'])
            ->whereBetween('waktu_bayar', [$awal, $akhir])->orderBy('waktu_bayar')->get();
        $pesanan = Pesanan::with(['pelanggan', 'pengguna'])->withSum('pembayaran as sudah_bayar', 'nominal')
            ->whereBetween('waktu_pesan', [$awal, $akhir])->orderBy('waktu_pesan')->get();
        $aktif = $pesanan->reject(fn (Pesanan $p) => $p->status_pengerjaan === 'batal');
        $xlsx = new TulisXlsx();
        $judul = 'Rekap '.$data['jenis'].' '.$awal->format('d-m-Y').' s.d. '.$akhir->format('d-m-Y');
        $xlsx->sheet('Ringkasan', [28, 22]);
        $xlsx->baris([[$judul, 1]]);
        $xlsx->baris([['Keterangan', 2], ['Jumlah', 2]]);
        $xlsx->baris([['Jumlah pesanan', 3], [$pesanan->count(), 4]]);
        $xlsx->baris([['Nilai pesanan non-batal', 3], [(float) $aktif->sum('total'), 4]]);
        $xlsx->baris([['Uang masuk', 3], [(float) $pembayaran->sum('nominal'), 4]]);
        $xlsx->baris([['Sisa tagihan', 3], [(float) $aktif->sum(fn (Pesanan $p) => $p->sisaTagihan()), 4]]);
        $xlsx->baris([['Pesanan batal', 3], [$pesanan->where('status_pengerjaan', 'batal')->count(), 4]]);

        $xlsx->sheet('Rincian Pesanan', [20, 22, 24, 18, 18, 18, 18, 20]);
        $xlsx->baris([['Kode', 2], ['Tanggal Pesan', 2], ['Pelanggan', 2], ['Total', 2], ['Dibayar', 2], ['Sisa', 2], ['Status Bayar', 2], ['Status Pengerjaan', 2]]);
        foreach ($pesanan as $p) {
            $xlsx->baris([[$p->kode, 3], [$p->waktu_pesan->format('d/m/Y H:i'), 3], [$p->pelanggan?->nama ?? '-', 3], [(float) $p->total, 4], [(float) ($p->sudah_bayar ?? 0), 4], [(float) $p->sisaTagihan(), 4], [label_status($p->status_bayar), 3], [label_status($p->status_pengerjaan), 3]]);
        }

        $xlsx->sheet('Rincian Pembayaran', [22, 20, 24, 18, 16, 24, 20]);
        $xlsx->baris([['Waktu Bayar', 2], ['Kode Pesanan', 2], ['Pelanggan', 2], ['Nominal', 2], ['Metode', 2], ['Catatan', 2], ['Pencatat', 2]]);
        foreach ($pembayaran as $b) {
            $xlsx->baris([[$b->waktu_bayar->format('d/m/Y H:i'), 3], [$b->pesanan?->kode ?? '-', 3], [$b->pesanan?->pelanggan?->nama ?? '-', 3], [(float) $b->nominal, 4], [ucfirst($b->metode), 3], [$b->catatan ?? '-', 3], [$b->pengguna?->nama ?? '-', 3]]);
        }
        $nama = 'Rekap-'.ucfirst($data['jenis']).'-'.$tanggal->format('Y-m-d').'.xlsx';
        $path = storage_path('app/'.$nama);
        $xlsx->simpan($path);
        return response()->download($path, $nama)->deleteFileAfterSend(true);
    }

    /**
     * Rekap transaksi per tahun dalam satu berkas Excel (.xlsx),
     * satu bulan = satu sheet, ditambah sheet "Ringkasan" per bulan.
     * Hanya Owner (dilindungi middleware peran:owner di routes).
     */
    public function excel(Request $request)
    {
        $tahun = (int) $request->validate([
            'tahun' => ['required', 'integer', 'min:2000', 'max:2999'],
        ])['tahun'];

        $namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $xlsx = new TulisXlsx;

        // ── Sheet 1: Ringkasan per bulan ─────────────────
        $xlsx->sheet('Ringkasan '.$tahun, [16, 14, 18, 18, 16, 13]);
        $xlsx->baris([['Rekap Transaksi '.$tahun.' — Ringkasan Per Bulan', 1]]);
        $xlsx->baris([
            ['Bulan', 2], ['Jumlah Pesanan', 2], ['Nilai Pesanan (non-batal)', 2],
            ['Uang Masuk (pembayaran)', 2], ['Sisa Tagihan', 2], ['Pesanan Batal', 2],
        ]);

        foreach ($namaBulan as $i => $bulan) {
            $data = $this->rekapBulan($tahun, $i + 1);
            $xlsx->baris([
                [$bulan, 3],
                [$data['pesanan']->count(), 3],
                [$data['nilaiPesanan'], 4],
                [$data['uangMasuk'], 4],
                [$data['tagihan'], 4],
                [$data['batal'], 3],
            ]);
        }

        $total = $this->rekapTahun($tahun);
        $xlsx->baris([
            ['TOTAL '.$tahun, 6], [$total['pesanan'], 6], [$total['nilaiPesanan'], 5],
            [$total['uangMasuk'], 5], [$total['tagihan'], 5], [$total['batal'], 6],
        ]);
        $xlsx->baris([['Catatan: nilai pesanan menghitung pesanan non-batal; uang masuk dihitung dari pembayaran valid.', 8]]);

        // ── Sheet per bulan: rincian pembayaran + pesanan ─
        foreach ($namaBulan as $i => $bulan) {
            $data = $this->rekapBulan($tahun, $i + 1);
            $xlsx->sheet($bulan.' '.$tahun, [14, 16, 20, 11, 15, 15, 14, 14, 14, 13, 16, 14, 24]);

            $xlsx->baris([['Rekap Transaksi '.$bulan.' '.$tahun, 1]]);
            $xlsx->baris([
                ['A. Pembayaran (uang masuk)', 2], ['', 2], ['', 2], ['', 2], ['', 2], ['', 2], ['', 2],
            ]);
            $xlsx->baris([
                ['Waktu Bayar', 2], ['Kode Pesanan', 2], ['Pelanggan', 2], ['Nominal', 2],
                ['Metode', 2], ['Catatan', 2], ['Pencatat', 2],
            ]);
            foreach ($data['pembayaran'] as $bayar) {
                $xlsx->baris([
                    [$bayar->waktu_bayar->format('d/m/Y H:i'), 3],
                    [$bayar->pesanan?->kode ?? '-', 3],
                    [$bayar->pesanan?->pelanggan?->nama ?? '-', 3],
                    [(float) $bayar->nominal, 4],
                    [ucfirst($bayar->metode), 3],
                    [$bayar->catatan ?? '-', 7],
                    [$bayar->pengguna?->nama ?? '-', 3],
                ]);
            }
            $xlsx->baris([
                ['Uang masuk '.$bulan, 6], ['', 6], ['', 6], [$data['uangMasuk'], 5], ['', 6], ['', 6], ['', 6],
            ]);
            $xlsx->baris(['', '', '', '', '', '', '']);

            $xlsx->baris([
                ['B. Pesanan bulan ini', 2], ['', 2], ['', 2], ['', 2], ['', 2], ['', 2], ['', 2],
                ['', 2], ['', 2], ['', 2], ['', 2], ['', 2], ['', 2],
            ]);
            $xlsx->baris([
                ['Kode', 2], ['Tanggal Pesan', 2], ['Pelanggan', 2], ['Jenis', 2],
                ['Telepon', 2], ['Waktu Ambil', 2], ['Total', 2], ['Dibayar', 2],
                ['Sisa', 2], ['Status Bayar', 2], ['Status Pengerjaan', 2], ['Dicatat Oleh', 2], ['Catatan', 2],
            ]);
            foreach ($data['pesanan'] as $pesanan) {
                $xlsx->baris([
                    [$pesanan->kode, 3],
                    [$pesanan->waktu_pesan->format('d/m/Y'), 3],
                    [$pesanan->pelanggan?->nama ?? '-', 3],
                    [ucfirst($pesanan->pelanggan?->jenis ?? '-'), 3],
                    [$pesanan->pelanggan?->no_telepon ?? '-', 3],
                    [$pesanan->waktu_ambil->format('d/m/Y H:i'), 3],
                    [(float) $pesanan->total, 4],
                    [$pesanan->sudah_bayar !== null ? (float) $pesanan->sudah_bayar : 0.0, 4],
                    [(float) $pesanan->sisaTagihan(), 4],
                    [label_status($pesanan->status_bayar), 3],
                    [label_status($pesanan->status_pengerjaan), 3],
                    [$pesanan->pengguna?->nama ?? '-', 3],
                    [$pesanan->catatan ?? '-', 7],
                ]);
            }
            $xlsx->baris([
                ['TOTAL', 6], ['', 6], ['', 6], ['', 6], ['', 6], ['', 6],
                [$data['nilaiPesanan'], 5], [$data['dibayar'], 5], [$data['tagihan'], 5],
                ['', 6], ['', 6], ['', 6], ['', 6],
            ]);
        }

        $path = storage_path('app/rekap-transaksi-'.$tahun.'.xlsx');
        $xlsx->simpan($path);

        return response()->download($path, 'Rekap-Transaksi-'.$tahun.'.xlsx')
            ->deleteFileAfterSend(true);
    }

    /** @return array{pesanan: mixed, pembayaran: mixed, nilaiPesanan: float, uangMasuk: float, dibayar: float, tagihan: float, batal: int} */
    private function rekapBulan(int $tahun, int $bulan): array
    {
        $awal = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $akhir = $awal->copy()->endOfMonth()->endOfDay();

        $pembayaran = Pembayaran::with(['pesanan:id,kode,id_pelanggan', 'pesanan.pelanggan:id,nama', 'pengguna:id,nama'])
            ->whereBetween('waktu_bayar', [$awal, $akhir])
            ->orderBy('waktu_bayar')
            ->orderBy('id')
            ->get();

        $pesanan = Pesanan::with(['pelanggan:id,nama,jenis,no_telepon', 'pengguna:id,nama'])
            ->whereBetween('waktu_pesan', [$awal, $akhir])
            ->withSum('pembayaran as sudah_bayar', 'nominal')
            ->orderBy('waktu_pesan')
            ->orderBy('id')
            ->get();

        $aktif = $pesanan->reject(fn (Pesanan $p) => $p->status_pengerjaan === 'batal')->values();

        return [
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'nilaiPesanan' => (float) $aktif->sum('total'),
            'uangMasuk' => (float) $pembayaran->sum('nominal'),
            'dibayar' => (float) $aktif->sum(fn (Pesanan $p) => (float) ($p->sudah_bayar ?? 0)),
            'tagihan' => (float) $aktif->sum(fn (Pesanan $p) => (float) $p->sisaTagihan()),
            'batal' => $pesanan->where('status_pengerjaan', 'batal')->count(),
        ];
    }

    /** @return array{pesanan: int, nilaiPesanan: float, uangMasuk: float, tagihan: float, batal: int} */
    private function rekapTahun(int $tahun): array
    {
        $awal = Carbon::create($tahun, 1, 1)->startOfDay();
        $akhir = Carbon::create($tahun, 12, 31)->endOfDay();

        $pesanan = Pesanan::withSum('pembayaran as sudah_bayar', 'nominal')
            ->whereBetween('waktu_pesan', [$awal, $akhir])
            ->get();
        $aktif = $pesanan->reject(fn (Pesanan $p) => $p->status_pengerjaan === 'batal')->values();

        return [
            'pesanan' => $pesanan->count(),
            'nilaiPesanan' => (float) $aktif->sum('total'),
            'uangMasuk' => (float) Pembayaran::whereBetween('waktu_bayar', [$awal, $akhir])->sum('nominal'),
            'tagihan' => (float) $aktif->sum(fn (Pesanan $p) => (float) $p->sisaTagihan()),
            'batal' => $pesanan->where('status_pengerjaan', 'batal')->count(),
        ];
    }

    /** @return array{transaksi: mixed, nilaiPesanan: float, uangMasuk: float, tagihan: float} */
    private function periode(Carbon $awal, Carbon $akhir): array
    {
        $transaksi = Pembayaran::with(['pesanan.pelanggan:id,nama', 'pengguna:id,nama'])
            ->whereBetween('waktu_bayar', [$awal, $akhir])
            ->orderBy('waktu_bayar')->get();

        $pesanan = Pesanan::whereBetween('waktu_pesan', [$awal, $akhir])
            ->where('status_pengerjaan', '!=', 'batal')
            ->withSum('pembayaran as sudah_bayar', 'nominal')
            ->get();

        $tagihan = $pesanan->filter(fn (Pesanan $p) => (float) $p->sisaTagihan() > 0)
            ->sum(fn (Pesanan $p) => (float) $p->sisaTagihan());

        return [
            'transaksi' => $transaksi,
            'nilaiPesanan' => (float) $pesanan->sum('total'),
            'uangMasuk' => (float) $transaksi->sum('nominal'),
            'tagihan' => (float) $tagihan,
        ];
    }
}
