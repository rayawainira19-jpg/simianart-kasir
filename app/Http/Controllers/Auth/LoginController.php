<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function tampilkan(): View
    {
        if (Auth::check()) {
            redirect()->route('dashboard')->send();
        }

        return view('auth.login');
    }

    public function masuk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_pengguna' => ['required', 'string'],
            'kata_sandi' => ['required', 'string'],
        ], [
            'required' => ':attribute wajib diisi.',
        ]);

        $kunci = strtolower($data['nama_pengguna']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()->withErrors(['nama_pengguna' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$detik} detik."])->onlyInput('nama_pengguna');
        }

        $pengguna = Pengguna::where('nama_pengguna', $data['nama_pengguna'])->first();

        if ($pengguna && ! $pengguna->aktif) {
            return back()->withErrors(['nama_pengguna' => 'Akun dinonaktifkan. Hubungi Owner.'])->onlyInput('nama_pengguna');
        }

        if (! Auth::attempt(['nama_pengguna' => $data['nama_pengguna'], 'password' => $data['kata_sandi'], 'aktif' => true], false)) {
            RateLimiter::hit($kunci, 60);

            return back()->withErrors(['kata_sandi' => 'Nama pengguna atau kata sandi salah.'])->onlyInput('nama_pengguna');
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
