<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;

class AuthController extends Controller
{
    /**
     * Proses form login (POST /auth).
     * Kredensial dicek ke tabel users lewat Auth::attempt() (password di-hash).
     * Setelah berhasil, user diarahkan sesuai rolenya.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return redirect()->route('auth')
                ->withInput($request->only('email'))
                ->with('error', 'Login gagal! Email atau password salah.');
        }

        // Cegah session fixation
        $request->session()->regenerate();

        if (Auth::user()->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
        }

        // Pelanggan tidak boleh "dilempar" ke halaman admin yang tadi dituju
        $request->session()->forget('url.intended');

        return redirect()->route('home')
            ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
    }


public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}

public function handleGoogleCallback()
{
    try {
        // Mengambil data user dari Google
        $googleUser = Socialite::driver('google')->user();

        // Mengambil email pengguna
        $email_user = $googleUser->getEmail();

        // Menampilkan email untuk pengecekan
        dd($email_user);

    } catch (\Exception $e) {

        // Menampilkan pesan error jika terjadi masalah
        dd($e->getMessage());
    }
}

    /**
     * Logout (POST /logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth')->with('success', 'Anda telah logout.');
    }

    /**
     * Proses form register (POST /register).
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            // Role SELALU customer untuk pendaftaran publik, tidak diambil dari input form
            'role'     => User::ROLE_CUSTOMER,
        ]);

        return redirect()->route('auth')->with('success', 'Registrasi berhasil, silakan login.');
    }
}
