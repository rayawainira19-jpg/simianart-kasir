<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class PromoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:viewAny,'.Promo::class, only: ['index']),
            new Middleware('can:create,'.Promo::class, only: ['create', 'store']),
            new Middleware('can:update,'.Promo::class, only: ['edit', 'update']),
        ];
    }

    public function index(): View
    {
        return view('promo.index', [
            'promo' => Promo::with('pengguna:id,nama')->orderByDesc('tanggal_mulai')->get(),
        ]);
    }

    public function create(): View
    {
        return view('promo.form', ['promo' => new Promo()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['id_pengguna'] = $request->user()->id;
        $data['aktif'] = $request->boolean('aktif');

        Promo::create($data);

        return redirect()->route('promo.index')->with('sukses', 'Promo tersimpan.');
    }

    public function edit(Promo $promo): View
    {
        return view('promo.form', ['promo' => $promo]);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['aktif'] = $request->boolean('aktif');

        $promo->update($data);

        return redirect()->route('promo.index')->with('sukses', 'Promo diperbarui.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_berakhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'required' => ':attribute wajib diisi.',
            'after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);
    }
}
