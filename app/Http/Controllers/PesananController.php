<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Services\LayananPesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $statusPengerjaan = (string) $request->query('status_pengerjaan');
        $statusBayar = (string) $request->query('status_bayar');

        $pesanan = Pesanan::query()
            ->with('pelanggan:id,nama')
            ->when($q !== '', fn ($cari) => $cari->where(fn ($wh) => $wh
                ->where('kode', 'like', "%{$q}%")
                ->orWhereHas('pelanggan', fn ($pl) => $pl->where('nama', 'like', "%{$q}%"))))
            ->when($statusPengerjaan !== '', fn ($cari) => $cari->where('status_pengerjaan', $statusPengerjaan))
            ->when($statusBayar !== '', fn ($cari) => $cari->where('status_bayar', $statusBayar))
            ->latest('waktu_pesan')
            ->paginate(15)->withQueryString();

        return view('pesanan.index', [
            'pesanan' => $pesanan,
            'q' => $q,
            'statusPengerjaan' => $statusPengerjaan,
            'statusBayar' => $statusBayar,
        ]);
    }

    public function create(): View
    {
        return view('pesanan.create', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(['id', 'nama', 'jenis', 'pelanggan_terpercaya']),
            'layanan' => Layanan::where('aktif', true)->orderBy('kategori')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, LayananPesanan $layananPesanan): RedirectResponse
    {
        $data = $request->validate([
            'id_pelanggan' => ['nullable', 'exists:pelanggan,id'],
            'pelanggan_baru.nama' => ['nullable', 'string', 'max:100'],
            'pelanggan_baru.no_telepon' => ['nullable', 'string', 'max:20'],
            'pelanggan_baru.jenis' => ['nullable', Rule::in(['perorangan', 'event', 'instansi'])],
            'pelanggan_baru.alamat' => ['nullable', 'string', 'max:500'],
            'waktu_pesan' => ['nullable', 'date'],
            'waktu_ambil' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'rincian' => ['required', 'array', 'min:1'],
            'rincian.*.id_layanan' => ['required', 'integer', 'exists:layanan,id'],
            'rincian.*.jumlah' => ['required', 'integer', 'min:1', 'max:9999'],
            'rincian.*.ukuran_nisan' => ['nullable', Rule::in(['20x30', '30x40', '40x60', 'custom'])],
            'rincian.*.panjang_custom_cm' => ['nullable', 'numeric', 'min:1', 'max:9999'],
            'rincian.*.lebar_custom_cm' => ['nullable', 'numeric', 'min:1', 'max:9999'],
            'rincian.*.harga_nisan_manual' => ['nullable', 'numeric', 'min:1', 'max:999999999'],
            'rincian.*.panjang_m' => ['nullable', 'numeric', 'min:0.01', 'max:9999'],
            'rincian.*.lebar_m' => ['nullable', 'numeric', 'min:0.01', 'max:9999'],
            'rincian.*.biaya_desain' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'rincian.*.jumlah_revisi' => ['nullable', 'integer', 'min:0', 'max:99'],
            'rincian.*.keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.',
            'waktu_ambil.after' => 'Waktu pengambilan harus setelah waktu pesan.',
        ]);

        // Pelanggan baru wajib punya nama dan jenis.
        if (empty($data['id_pelanggan'])) {
            if (empty($data['pelanggan_baru']['nama'] ?? null) || empty($data['pelanggan_baru']['jenis'] ?? null)) {
                return back()->withErrors(['id_pelanggan' => 'Pilih pelanggan lama, atau lengkapi nama dan jenis pelanggan baru.'])->withInput();
            }
        }

        $pesanan = $layananPesanan->simpan($data, $data['rincian'], $request->user());

        return redirect()->route('pesanan.show', $pesanan)->with('sukses', "Pesanan {$pesanan->kode} tersimpan.");
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['pelanggan', 'pengguna:id,nama', 'rincian.layanan:id,nama,kategori,cara_hitung,satuan', 'pembayaran.pengguna:id,nama']);

        return view('pesanan.show', [
            'pesanan' => $pesanan,
            'sudahDibayar' => $pesanan->totalPembayaran(),
            'sisa' => $pesanan->sisaTagihan(),
        ]);
    }

    public function perbaruiStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $data = $request->validate([
            'status_pengerjaan' => ['required', Rule::in(Pesanan::STATUS_PENGERJAAN)],
        ], ['in' => 'Status pengerjaan tidak valid.']);

        $pesanan->update(['status_pengerjaan' => $data['status_pengerjaan']]);

        Log::notice('pesanan.status_diubah', [
            'pesanan' => $pesanan->kode,
            'status_baru' => $data['status_pengerjaan'],
            'oleh' => $request->user()->nama_pengguna,
        ]);

        return back()->with('sukses', 'Status pengerjaan diperbarui.');
    }
}
