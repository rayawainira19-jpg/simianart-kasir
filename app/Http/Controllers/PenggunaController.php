<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:viewAny,'.Pengguna::class, only: ['index']),
            new Middleware('can:create,'.Pengguna::class, only: ['create', 'store']),
            new Middleware('can:update,'.Pengguna::class, only: ['edit', 'update']),
        ];
    }

    public function index(): View
    {
        return view('pengguna.index', [
            'pengguna' => Pengguna::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pengguna.form', ['target' => new Pengguna()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['kata_sandi'] = $request->input('kata_sandi'); // hash otomatis via cast 'hashed'

        Pengguna::create($data);

        return redirect()->route('pengguna.index')->with('sukses', 'Akun pengguna baru dibuat.');
    }

    public function edit(Pengguna $pengguna): View
    {
        return view('pengguna.form', ['target' => $pengguna]);
    }

    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $data = $this->validasi($request, $pengguna);

        if ($request->filled('kata_sandi')) {
            $data['kata_sandi'] = $request->input('kata_sandi');
        } else {
            unset($data['kata_sandi']);
        }

        // Pengaman: owner tidak boleh menonaktifkan atau menurunkan perannya sendiri.
        if ($pengguna->id === $request->user()->id) {
            $data['aktif'] = true;
            $data['peran'] = 'owner';
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('sukses', 'Akun pengguna diperbarui.');
    }

    private function validasi(Request $request, ?Pengguna $target = null): array
    {
        $aturanSandi = $target ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'];

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nama_pengguna' => ['required', 'string', 'max:50', 'alpha_dash',
                Rule::unique('pengguna', 'nama_pengguna')->ignore($target?->id)],
            'kata_sandi' => $aturanSandi,
            'peran' => ['required', Rule::in(['owner', 'admin'])],
            'aktif' => ['sometimes', 'boolean'],
        ], [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai akun lain.',
            'kata_sandi.min' => 'Kata sandi minimal 8 karakter.',
        ]);
    }
}
