<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Pengaturan;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = $request->user();

        return $pengguna->isOwner()
            ? $this->owner($pengguna)
            : $this->admin($pengguna);
    }

    private function owner($pengguna): View
    {
        $hariIni = Carbon::today();
        $pemasukanHariIni = Pembayaran::whereDate('waktu_bayar', $hariIni)->sum('nominal');
        $pemasukanBulanIni = Pembayaran::whereYear('waktu_bayar', $hariIni->year)
            ->whereMonth('waktu_bayar', $hariIni->month)->sum('nominal');

        // Pemetaan arus masuk: tunai -> kas; transfer/QRIS -> rekening.
        $masukKas = (float) Pembayaran::where('metode', 'tunai')->sum('nominal');
        $masukRekening = (float) Pembayaran::whereIn('metode', ['transfer', 'qris'])->sum('nominal');
        $keluarKas = (float) Pengeluaran::where('sumber_dana', 'kas')->sum('nominal');
        $keluarRekening = (float) Pengeluaran::where('sumber_dana', 'rekening')->sum('nominal');
        $saldoKas = $masukKas - $keluarKas;
        $saldoRekening = $masukRekening - $keluarRekening;

        $hitungStatus = Pesanan::selectRaw('status_pengerjaan, count(*) as jumlah')
            ->groupBy('status_pengerjaan')->pluck('jumlah', 'status_pengerjaan');
        $totalPesanan = array_sum($hitungStatus->all());

        // Grafik pemasukan 14 hari terakhir
        $grafik = [];
        for ($i = 13; $i >= 0; $i--) {
            $tanggal = $hariIni->copy()->subDays($i);
            $grafik[] = [
                'tanggal' => $tanggal->isoFormat('DD MMM'),
                'nilai' => (float) Pembayaran::whereDate('waktu_bayar', $tanggal)->sum('nominal'),
            ];
        }
        $grafikMaks = max(1.0, max(array_column($grafik, 'nilai')));

        $tagihan = $this->pesananBerTagihan();
        $piutang = $tagihan->sum(fn (Pesanan $p) => (float) $p->sisaTagihan());

        return view('dashboard.owner', [
            'totalPesanan' => $totalPesanan,
            'pesananBaru' => $hitungStatus['baru'] ?? 0,
            'pesananProses' => ($hitungStatus['desain'] ?? 0) + ($hitungStatus['cetak'] ?? 0),
            'pesananSiap' => $hitungStatus['siap'] ?? 0,
            'pemasukanHariIni' => $pemasukanHariIni,
            'pemasukanBulanIni' => $pemasukanBulanIni,
            'pengeluaranHariIni' => Pengeluaran::whereDate('waktu_pengeluaran', $hariIni)->sum('nominal'),
            'pengeluaranBulanIni' => Pengeluaran::whereYear('waktu_pengeluaran', $hariIni->year)->whereMonth('waktu_pengeluaran', $hariIni->month)->sum('nominal'),
            'saldoKas' => $saldoKas,
            'saldoRekening' => $saldoRekening,
            'saldoTersedia' => $saldoKas + $saldoRekening,
            'jumlahTagihan' => $tagihan->count(),
            'piutang' => $piutang,
            'grafik' => $grafik,
            'grafikMaks' => $grafikMaks,
            'transaksiTerakhir' => Pembayaran::with(['pesanan:id,kode', 'pengguna:id,nama'])
                ->latest('waktu_bayar')->limit(8)->get(),
            'layananAktif' => \App\Models\Layanan::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    private function admin($pengguna): View
    {
        $hariIni = Carbon::today();
        $mingguDepan = $hariIni->copy()->addDays(7);

        $hitungStatus = Pesanan::selectRaw('status_pengerjaan, count(*) as jumlah')
            ->groupBy('status_pengerjaan')->pluck('jumlah', 'status_pengerjaan');

        $tagihan = $this->pesananBerTagihan();

        return view('dashboard.admin', [
            'pesananHariIni' => Pesanan::whereDate('waktu_pesan', $hariIni)->count(),
            'pesananBaru' => $hitungStatus['baru'] ?? 0,
            'pesananDesain' => $hitungStatus['desain'] ?? 0,
            'pesananCetak' => $hitungStatus['cetak'] ?? 0,
            'pesananSiap' => $hitungStatus['siap'] ?? 0,
            'pesananSelesai' => $hitungStatus['selesai'] ?? 0,
            'jumlahTagihan' => $tagihan->count(),
            'totalSisaTagihan' => $tagihan->sum(fn (Pesanan $p) => (float) $p->sisaTagihan()),
            'transaksiTerakhir' => Pembayaran::with(['pesanan:id,kode', 'pengguna:id,nama'])
                ->latest('waktu_bayar')->limit(5)->get(),
            'jadwalAmbil' => Pesanan::with('pelanggan:id,nama,no_telepon')
                ->whereIn('status_pengerjaan', ['baru', 'desain', 'cetak', 'siap'])
                ->whereBetween('waktu_ambil', [$hariIni->copy()->startOfDay(), $mingguDepan->copy()->endOfDay()])
                ->orderBy('waktu_ambil')->limit(8)->get(),
        ]);
    }

    /** Query pesanan yang masih memiliki sisa tagihan (pesanan batal tidak dihitung). */
    private function pesananBerTagihan()
    {
        return Pesanan::query()
            ->where('status_pengerjaan', '!=', 'batal')
            ->where('status_bayar', '!=', 'lunas')
            ->withSum('pembayaran as sudah_bayar', 'nominal')
            ->with('pelanggan:id,nama,no_telepon')
            ->get()
            ->filter(fn (Pesanan $p) => (float) $p->sisaTagihan() > 0);
    }
}
