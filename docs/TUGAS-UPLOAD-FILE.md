# Pertemuan 13 - Upload Files (bahan untuk Tldraw)

Cara pakai: gambar tiap diagram di Tldraw (kotak = isi kolom "Kotak"), lalu capture kode
yang relevan (file + baris) dan tempel di canvas yang sama. Hasil akhir: 2 file PNG.

---------------------------------------------------------------------------
## PNG 1 - Pertanyaan 1 (Code Flow) + Pertanyaan 2 (Explanation)
---------------------------------------------------------------------------

### 1. Code Flow - Single Upload (foto profil user)

| Langkah | Kotak (nama + file) | Penjelasan singkat |
|---|---|---|
| 1 | **Form** `admin/user/_form.blade.php`, `admin/profile/edit.blade.php` | `<form enctype="multipart/form-data">` + `<input type="file" name="photo">` |
| 2 | **Route** `routes/web.php` | `POST /user` (user.store), `PUT /user/{id}` (user.update), `PUT /profile/photo` |
| 3 | **Validasi** `UserController@store/update`, `ProfileController@updatePhoto` | `nullable\|image\|mimes:jpg,jpeg,png,webp\|max:2048` |
| 4 | **Simpan file ke Storage** | `$request->file('photo')->store('profile-photos','public')` -> `storage/app/public/profile-photos/abc123.jpg`; Laravel membuat nama acak (hash) |
| 5 | **Simpan path ke Database** | `$user->photo = 'profile-photos/abc123.jpg'; $user->save();` (kolom `users.photo`) |
| 6 | **Hapus file lama** | `Storage::disk('public')->delete($oldPhoto)` |
| 7 | **Redirect + flash** | `redirect()->route(...)->with('success', ...)` |
| 8 | **Tampil kembali** | Blade: `auth()->user()->photoUrl()` -> `asset('storage/'.$photo)` -> `<img src="http://host/storage/profile-photos/abc123.jpg">` |
| 9 | **Symlink** | `php artisan storage:link` : `public/storage` -> `storage/app/public`, sehingga browser bisa mengakses file |

Panah: Browser -> Form -> Route -> Controller (Validasi) -> Storage (file) + Database (path) -> Redirect -> View -> `<img>` -> `public/storage` (symlink) -> file.

### 1b. Code Flow - Multiple Upload (gambar produk)

| Langkah | Kotak | Penjelasan |
|---|---|---|
| 1 | **Form** `admin/product/create.blade.php` | `<input type="file" name="images[]" multiple>` |
| 2 | **Route** | `POST /product` (product.store), `PUT /product/{id}` (product.update) |
| 3 | **Validasi** `ProductController@store` | `images` = `nullable\|array\|max:5`, `images.*` = `image\|mimes:...\|max:2048` |
| 4 | **DB::transaction** | Simpan produk -> dapat `product_id` |
| 5 | **foreach file** | `$file->store('product-images','public')` lalu `$product->images()->create(['path'=>$path])` |
| 6 | **Tampil di Guest** `GuestController@index` | `Product::with(['category','images'])->latest('product_id')->take(8)->get()` |
| 7 | **View** `guest/partials/_product-list.blade.php` | `@foreach($product->images as $img)` -> `<img src="{{ $img->url() }}">` dalam carousel Bootstrap |

### 2. Explanation - Apa yang disimpan di Database vs Storage?

| | Database | Storage |
|---|---|---|
| Isi | **Path/nama file** (teks), mis. `profile-photos/abc123.jpg` pada `users.photo`; `product-images/xyz.jpg` pada `product_images.path` | **File gambar asli** (binary) di `storage/app/public/profile-photos` dan `storage/app/public/product-images` |
| Ukuran | Kecil (beberapa puluh byte per baris) | Besar (ratusan KB - MB) |
| Fungsi | Menghubungkan file dengan data (user / produk) | Menyimpan isi file |

Mengapa dipisahkan:
1. Database dirancang untuk data terstruktur yang di-query; file biner besar membuat tabel membengkak, backup dan query melambat.
2. File dapat langsung dilayani web server (lewat `public/storage`) tanpa melewati query DB.
3. Storage mudah dipindah ke cloud (S3) cukup mengganti disk, tanpa mengubah struktur database.
4. Database menyimpan referensi sehingga relasi tetap rapi (1 produk -> banyak gambar) dan file mudah dihapus saat data dihapus.

---------------------------------------------------------------------------
## PNG 2 - Pertanyaan 3 (Code Analysis): Single vs Multiple Upload
---------------------------------------------------------------------------

| Aspek | Single Upload (foto profil user) | Multiple Upload (gambar produk) |
|---|---|---|
| **Form** | `<input type="file" name="photo">` | `<input type="file" name="images[]" multiple>` (tanda `[]` + atribut `multiple`) |
| **enctype** | `multipart/form-data` | `multipart/form-data` |
| **Data di request** | 1 objek `UploadedFile` : `$request->file('photo')` | Array `UploadedFile` : `$request->file('images')` |
| **Validasi** | `'photo' => 'nullable\|image\|mimes:...\|max:2048'` | `'images' => 'nullable\|array\|max:5'` + `'images.*' => 'image\|mimes:...\|max:2048'` |
| **Controller** | `hasFile('photo')` -> `store()` sekali | `foreach ($request->file('images', []) as $file) { store() ; create() }` |
| **Pembungkus** | Tidak perlu transaksi | `DB::transaction` + bersihkan file jika gagal |
| **Update** | Simpan file baru, timpa kolom, hapus file lama | Tambah gambar baru + centang `delete_images[]` untuk menghapus sebagian |
| **Database** | 1 kolom `users.photo` (nullable) di tabel yang sama; relasi 1 user : 1 foto | Tabel baru `product_images` (`image_id`, `product_id` FK, `path`); relasi one-to-many `Product hasMany ProductImage` |
| **Model** | `User::photoUrl()` | `Product::images()` + `ProductImage::url()` |
| **Tampilan** | 1 `<img>` | `@foreach` + carousel |
| **Hapus data** | Hapus file `photo` | FK `cascadeOnDelete` menghapus baris, file dihapus dengan `Storage::delete($paths)` |

---------------------------------------------------------------------------
## Cara menjalankan
---------------------------------------------------------------------------

```
php artisan migrate          # menambah users.photo dan tabel product_images
php artisan storage:link     # WAJIB, membuat public/storage -> storage/app/public
php artisan serve
```

Cek `APP_URL` di `.env` sesuai alamat yang dipakai (mis. `http://localhost:8000`).

Skenario uji (untuk capture):
1. Login admin -> klik foto/nama di header -> **Profil Saya** -> pilih foto -> Simpan Foto (single).
2. **Data User** -> Tambah/Edit User -> isi Foto Profil (single).
3. **Data Produk** -> Tambah Produk -> pilih 2-5 gambar sekaligus (multiple).
4. Buka `/` (guest) -> bagian **Menu Kantinku** -> carousel gambar produk.
5. Cek `storage/app/public/...` (file) dan tabel `users` / `product_images` (path) untuk bukti Pertanyaan 2.
