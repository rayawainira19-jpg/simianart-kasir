<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengeluaranController extends Controller
{
    private const KATEGORI = [
        'Bahan Produksi', 'Peralatan', 'Operasional', 'Transportasi',
        'Perawatan/Perbaikan', 'Gaji/Insentif', 'Lainnya',
    ];

    public function index(Request $request): View
    {
        $awal = $request->date('dari')?->startOfDay();
        $akhir = $request->date('sampai')?->endOfDay();

        $query = Pengeluaran::with('pengguna:id,nama')->orderByDesc('waktu_pengeluaran');
        if ($awal) $query->where('waktu_pengeluaran', '>=', $awal);
        if ($akhir) $query->where('waktu_pengeluaran', '<=', $akhir);

        $daftar = $query->paginate(15)->withQueryString();
        $totalKas = Pengeluaran::query()->where('sumber_dana', 'kas');
        if ($awal) $totalKas->where('waktu_pengeluaran', '>=', $awal);
        if ($akhir) $totalKas->where('waktu_pengeluaran', '<=', $akhir);
        $totalRekening = Pengeluaran::where('sumber_dana', 'rekening');
        if ($awal) $totalRekening->where('waktu_pengeluaran', '>=', $awal);
        if ($akhir) $totalRekening->where('waktu_pengeluaran', '<=', $akhir);

        return view('pengeluaran.index', [
            'daftar' => $daftar,
            'kategori' => self::KATEGORI,
            'totalKas' => $totalKas->sum('nominal'),
            'totalRekening' => $totalRekening->sum('nominal'),
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'waktu_pengeluaran' => ['required', 'date'],
            'kategori' => ['required', 'in:'.implode(',', self::KATEGORI)],
            'uraian' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:0.01', 'max:9999999999'],
            'sumber_dana' => ['required', 'in:kas,rekening'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['id_pengguna'] = $request->user()->id;
        Pengeluaran::create($data);

        return redirect()->route('pengeluaran.index')->with('sukses', 'Pengeluaran berhasil dicatat.');
    }
}
