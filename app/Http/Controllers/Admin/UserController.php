<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class UserController extends Controller
{
    /**
     * Pesan validasi (Bahasa Indonesia), dipakai oleh store() dan update().
     */
    private function messages(): array
    {
        return [
            'name.required'      => 'Nama wajib diisi.',
            'name.max'           => 'Nama maksimal 100 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh user lain.',
            'role.required'      => 'Role wajib dipilih.',
            'role.in'            => 'Role tidak valid.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password.',
            'photo.image'        => 'File foto harus berupa gambar.',
            'photo.mimes'        => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function index()
    {
        $data['dataUser'] = User::all();
        return view('admin.user.index', $data);
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->messages());

        $photoPath = null;

        try {
            // SINGLE UPLOAD: simpan file ke storage/app/public/profile-photos, path-nya disimpan ke DB
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('profile-photos', 'public');
                $data['photo'] = $photoPath;
            }

            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['password'] = Hash::make($request->password);
            $data['role'] = $request->role;

            $user = User::create($data);
        } catch (Throwable $e) {
            report($e);

            // Insert gagal -> hapus file yang sudah terlanjur tersimpan agar tidak menjadi file yatim
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            return back()->withInput()->with('error', 'Data user gagal disimpan, silakan coba lagi.');
        }

        // Kirim notifikasi ke user baru (info akun + link reset password).
        // Data sudah tersimpan, jadi kegagalan SMTP tidak membatalkan penambahan user.
        try {
            $user->notify(new WelcomeUser(Password::createToken($user)));
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('user.index')
                ->with('success', 'Penambahan Data Berhasil, tetapi email notifikasi gagal dikirim.');
        }

        return redirect()->route('user.index')->with('success', 'Penambahan Data Berhasil! Email notifikasi sudah dikirim.');
    }

    public function edit(string $id)
    {
        $data['dataUser'] = User::findOrFail($id);
        return view('admin.user.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            // Saat edit, password boleh dikosongkan (berarti password lama dipertahankan)
            'password' => 'nullable|min:8|confirmed',
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->messages());

        // Admin tidak boleh menurunkan role dirinya sendiri (agar tidak terkunci dari sistem)
        if ($user->id === Auth::id() && $request->role !== User::ROLE_ADMIN) {
            return back()->withInput()->with('error', 'Anda tidak bisa mengubah role akun Anda sendiri.');
        }

        $oldPhoto = $user->photo;
        $newPhoto = null;

        try {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->role = $request->role;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            // Ganti foto: simpan file baru dulu, path baru ditimpa ke kolom photo
            if ($request->hasFile('photo')) {
                $newPhoto = $request->file('photo')->store('profile-photos', 'public');
                $user->photo = $newPhoto;
            }

            $user->save();

            // Setelah DB berhasil diubah, baru hapus file lama dari storage
            if ($newPhoto && $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } catch (Throwable $e) {
            report($e);

            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            return back()->withInput()->with('error', 'Perubahan data user gagal disimpan, silakan coba lagi.');
        }

        return redirect()->route('user.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Admin tidak boleh menghapus akunnya sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        try {
            $photo = $user->photo;
            $user->delete();

            // Hapus file fisik agar storage tidak menumpuk
            if ($photo) {
                Storage::disk('public')->delete($photo);
            }
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('user.index')->with('error', 'Data user gagal dihapus.');
        }

        return redirect()->route('user.index')->with('success', 'Data berhasil dihapus');
    }
}
