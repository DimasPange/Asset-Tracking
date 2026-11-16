<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    /**
     * Menampilkan halaman/form login.
     */
    public function create()
    {
        return view('auth.login'); // Sesuaikan dengan path view/blade login Anda
    }

    /**
     * Memproses permintaan login dari pengguna.
     */
    public function store(Request $request)
    {
        // 1. Validasi input email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek kecocokan data ke database menggunakan Auth::attempt
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                $user = Auth::user();
                $alert = 'Selamat datang kembali, ' . $user->role . '! Anda berhasil masuk.';

                $pesan = 'Selamat datang kembali, ' . $user->name . '! Anda berhasil masuk.';

                if ($user->role === 'admin') {
                    return redirect('/admin/dashboard')->with('success', $alert);
                } elseif ($user->role === 'petugas') {
                    return redirect('/petugas/dashboard')->with('success', $alert);
                } elseif ($user->role === 'peminjam') {
                    return redirect('/peminjam/dashboard')->with('success', $pesan);
                }

                Auth::logout();
                return redirect('/login')->withErrors(['email' => 'Role tidak valid.']);
            }

            return back()->withErrors([
                'email' => 'Email atau kata sandi salah.',
            ])->onlyInput('email');

        }

        // 4. Jika login gagal (email/password salah)
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Memproses keluar (logout) pengguna.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
