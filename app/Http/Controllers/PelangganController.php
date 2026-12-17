<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $pelanggan = Pelanggan::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($cari) => $cari
                ->where('nama', 'like', "%{$q}%")
                ->orWhere('no_telepon', 'like', "%{$q}%")))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('pelanggan.index', ['pelanggan' => $pelanggan, 'q' => $q]);
    }

    public function create(): View
    {
        return view('pelanggan.form', ['pelanggan' => new Pelanggan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['pelanggan_terpercaya'] = $request->boolean('pelanggan_terpercaya') && $request->user()->isOwner();

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan baru tersimpan.');
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.form', ['pelanggan' => $pelanggan]);
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $data = $this->validasi($request, $pelanggan);

        // Penanda pelanggan terpercaya hanya boleh diubah Owner (berdampak ke aturan DP).
        $data['pelanggan_terpercaya'] = $request->boolean('pelanggan_terpercaya') && $request->user()->isOwner();

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('sukses', 'Data pelanggan diperbarui.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis' => ['required', 'in:perorangan,event,instansi'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
        ]);
    }
}
