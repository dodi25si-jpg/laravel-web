<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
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
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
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

        return redirect()->route('customer.home')
            ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
    }

    /**
     * Langkah 1 Login Google: arahkan browser ke halaman login Google (GET /auth/redirect-google).
     */
    public function redirectToGoogle()
    {
        // Samakan alamat dengan GOOGLE_REDIRECT_URL (127.0.0.1 vs localhost membuat sesi hilang)
        $url = parse_url((string) config('services.google.redirect'));
        $host = ($url['host'] ?? '').(isset($url['port']) ? ':'.$url['port'] : '');

        if (isset($url['host']) && request()->getHttpHost() !== $host) {
            return redirect()->away($url['scheme'].'://'.$host.'/auth/redirect-google');
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Langkah 2 Login Google: Google mengembalikan user ke sini (GET /google/callback).
     * - Email sudah terdaftar  -> langsung login sebagai user tersebut.
     * - Email belum terdaftar  -> dibuatkan akun baru (role customer), lalu login.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('auth')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();

        if (! $email) {
            return redirect()->route('auth')
                ->with('error', 'Akun Google Anda tidak menyediakan alamat email.');
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: $email,
                'email' => $email,
                // Akun Google tidak punya password lokal; diisi acak (otomatis di-hash oleh cast 'hashed').
                'password' => Str::random(40),
                // Role SELALU customer untuk pendaftaran publik
                'role' => User::ROLE_CUSTOMER,
            ]);

            // Email dari Google sudah diverifikasi oleh Google
            $user->forceFill(['email_verified_at' => now()])->save();

            // Kirim email berisi tautan untuk membuat password sendiri
            try {
                $user->notify(new WelcomeUser(Password::createToken($user)));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        Auth::login($user, true);

        // Cegah session fixation
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang, '.$user->name.'!');
        }

        $request->session()->forget('url.intended');

        return redirect()->route('customer.home')
            ->with('success', 'Selamat datang, '.$user->name.'!');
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
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Masuk dengan Google atau pakai Lupa Password.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // Role SELALU customer untuk pendaftaran publik, tidak diambil dari input form
            'role' => User::ROLE_CUSTOMER,
        ]);

        // EMAIL #1: kirim email selamat datang + link reset password.
        // Jika SMTP bermasalah, registrasi tetap berhasil (akun sudah tersimpan).
        try {
            $token = Password::createToken($user);
            $user->notify(new WelcomeUser($token));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('auth')->with('success', 'Registrasi berhasil, silakan cek email Anda lalu login.');
    }
}
