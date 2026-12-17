<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayananRequest;
use App\Http\Requests\UpdateLayananRequest;
use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class LayananController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:viewAny,'.Layanan::class, only: ['index']),
            new Middleware('can:create,'.Layanan::class, only: ['create', 'store']),
            new Middleware('can:update,layanan', only: ['edit', 'update']),
            new Middleware('can:delete,layanan', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $layanan = Layanan::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")->orWhere('kategori', 'like', "%{$q}%");
            }))
            ->orderBy('kategori')->orderBy('nama')
            ->paginate(15)->withQueryString();

        return view('layanan.index', compact('layanan', 'q'));
    }

    public function create(): View { return view('layanan.form', ['layanan' => new Layanan()]); }

    public function store(StoreLayananRequest $request): RedirectResponse
    {
        Layanan::create($this->siapkanData($request->validated()));
        return redirect()->route('layanan.index')->with('sukses', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View { return view('layanan.form', compact('layanan')); }

    public function update(UpdateLayananRequest $request, Layanan $layanan): RedirectResponse
    {
        $layanan->update($this->siapkanData($request->validated()));
        return redirect()->route('layanan.index')->with('sukses', 'Perubahan layanan berhasil disimpan.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        try {
            if ($layanan->rincianPesanan()->exists()) {
                return back()->with('galat', 'Layanan tidak dapat dihapus karena sudah digunakan dalam pesanan. Nonaktifkan layanan jika tidak digunakan lagi.');
            }
            $layanan->delete();
        } catch (QueryException) {
            return back()->with('galat', 'Layanan tidak dapat dihapus karena masih terhubung dengan data lain.');
        }

        return redirect()->route('layanan.index')->with('sukses', 'Layanan berhasil dihapus.');
    }

    private function siapkanData(array $data): array
    {
        $data['satuan'] = $data['cara_hitung'] === 'per_m2' ? 'm²' : ($data['satuan'] ?? 'pcs');
        $data['aktif'] = (bool) ($data['aktif'] ?? false);
        return $data;
    }
}
