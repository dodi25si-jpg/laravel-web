<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /** Form "Lupa Password" (input email). */
    public function showForgotForm()
    {
        return view('guest.forgot-password');
    }

    /**
     * Kirim tautan reset ke email.
     * Pesan sukses sengaja sama baik email terdaftar maupun tidak,
     * agar orang lain tidak bisa menebak email siapa saja yang terdaftar.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()
                ->with('error', 'Terlalu sering meminta reset. Coba lagi beberapa saat lagi.');
        }

        return back()->with('success', 'Jika email terdaftar, tautan untuk reset password sudah dikirim. Silakan cek email Anda.');
    }

    /** Form password baru (dibuka dari tautan di email). */
    public function showResetForm(Request $request, string $token)
    {
        return view('guest.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /** Simpan password baru. */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password baru.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // cast 'hashed' pada model User akan meng-hash password otomatis
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));

                try {
                    $user->notify(new \App\Notifications\PasswordChanged);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            if (auth()->check()) {
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->route('auth')
                ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
        }

        return back()->withInput($request->only('email'))
            ->with('error', 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.');
    }
}
