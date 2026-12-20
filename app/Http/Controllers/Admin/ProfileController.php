<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Halaman "Profil Saya" (GET /profile)
    public function edit()
    {
        $data['user'] = Auth::user();
        return view('admin.profile.edit', $data);
    }

    // Update foto profil milik user yang sedang login (PUT /profile/photo)
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'photo.required' => 'Pilih file foto terlebih dahulu.',
            'photo.image'    => 'File foto harus berupa gambar.',
            'photo.mimes'    => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = Auth::user();
        $oldPhoto = $user->photo;

        // 1) simpan file ke storage/app/public/profile-photos  2) simpan path ke DB  3) hapus file lama
        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->photo = $path;
        $user->save();

        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diperbarui!');
    }
}
