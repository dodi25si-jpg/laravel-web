<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('customer.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Pakai file di bawah 2 MB.',
        ]);

        $user = $request->user();
        $old = $user->photo;
        $user->name = $data['name'];
        if ($request->hasFile('photo')) {
            $user->photo = $request->file('photo')->store('profile-photos', 'public');
        }
        $user->save();

        if ($old && $old !== $user->photo) {
            Storage::disk('public')->delete($old);
        }

        $parts = preg_split('/\s+/', trim($user->name), 2);
        $user->customerProfile()->update(['first_name' => $parts[0], 'last_name' => $parts[1] ?? '-']);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function passwordLink(Request $request)
    {
        try {
            $status = Password::sendResetLink(['email' => $request->user()->email]);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Email gagal dikirim. Periksa pengaturan MAIL di file .env.');
        }

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Tautan ganti password sudah dikirim ke '.$request->user()->email.'.')
            : back()->with('error', 'Tunggu sebentar sebelum meminta tautan lagi.');
    }
}
