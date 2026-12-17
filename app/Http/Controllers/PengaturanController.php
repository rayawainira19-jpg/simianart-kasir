<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    private const KUNCI = ['nama_usaha', 'alamat_usaha', 'telepon_usaha', 'catatan_invoice'];

    public function edit(Request $request): View
    {
        $this->authorize('update', Pengaturan::class);

        return view('pengaturan.edit', [
            'nilai' => collect(self::KUNCI)
                ->mapWithKeys(fn ($kunci) => [$kunci => Pengaturan::ambil($kunci)]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('update', Pengaturan::class);

        $data = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:100'],
            'alamat_usaha' => ['nullable', 'string', 'max:300'],
            'telepon_usaha' => ['nullable', 'string', 'max:30'],
            'catatan_invoice' => ['nullable', 'string', 'max:300'],
        ], ['required' => ':attribute wajib diisi.']);

        foreach (self::KUNCI as $kunci) {
            Pengaturan::simpan($kunci, $data[$kunci] ?? null);
        }

        return back()->with('sukses', 'Pengaturan sistem diperbarui.');
    }
}
