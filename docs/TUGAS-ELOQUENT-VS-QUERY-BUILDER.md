# Tugas: Eloquent vs Query Builder (Project Kantinku)

## Ringkasan
| Item | CRUD Pesanan | CRUD Ulasan |
|---|---|---|
| Teknik | **Query Builder** (`DB::table()`) | **Eloquent ORM** (Model `Review`) |
| Controller | `Admin/OrderController.php` | `Admin/ReviewController.php` |
| Model | *(tidak ada, sengaja)* | `app/Models/Review.php` |
| Tabel | `orders` | `reviews` |
| Relasi | `customer_id` -> `customers`, `product_id` -> `products` | `customer_id` -> `customers`, `product_id` -> `products` |
| Halaman Guest (Partial View) | `guest/partials/_order-list.blade.php` | `guest/partials/_review-list.blade.php` |

Alur data: `Customer` 1---N `Pesanan` N---1 `Product` dan `Customer` 1---N `Ulasan` N---1 `Product`.

## Perbandingan sintaks (operasi yang sama)
| Operasi | Query Builder | Eloquent |
|---|---|---|
| Ambil semua | `DB::table('orders')->get()` | `Review::all()` |
| Ambil 1 data | `DB::table('orders')->where('order_id',$id)->first()` | `Review::findOrFail($id)` |
| Tambah | `DB::table('orders')->insert([...])` | `Review::create([...])` |
| Ubah | `DB::table('orders')->where(...)->update([...])` | `$review->update([...])` |
| Hapus | `DB::table('orders')->where(...)->delete()` | `$review->delete()` |
| Relasi / join | `->join('customers', 'orders.customer_id', '=', 'customers.customer_id')` | `Review::with(['customer','product'])` |
| Timestamps | manual (`'created_at' => now()`) | otomatis |
| Hasil | `stdClass` object / Collection | Objek Model (bisa punya method & relasi) |

## Kapan memakai yang mana
- **Eloquent**: CRUD biasa, ada relasi antar tabel, ingin kode ringkas dan mudah dibaca.
- **Query Builder**: query kompleks / laporan (banyak join, agregat), butuh performa, atau tidak perlu Model.

## Letak penerapan di project
- Eloquent  : `ReviewController`, `Review`, relasi `Customer::reviews()`, `Product::reviews()`, `Review::customer()`, `Review::product()`,
  serta `GuestController@index` bagian `Review::with([...])`.
- Query Builder : `OrderController` (semua method), `GuestController@index` bagian `DB::table('orders')->join(...)`,
  pengecekan hapus di `ProductController@destroy` & `CustomerController@destroy`.

## Bahan Tldraw (Before -> After)
1. Error git: `pfw_dodi_lab` (repo git di dalam repo) bikin merge conflict -> `git rm --cached pfw_dodi_lab` + masuk `.gitignore`.
2. Error migrasi: `Base table 'categories' already exists` (migrasi ganda) -> hapus migrasi duplikat.
3. Duplicate route name `question.store` -> hapus salah satu.
4. Route `/mahasiswa/{profil}` kosong untuk nilai lain -> tambah `abort(404)`.
5. `MatakuliahController@show` memakai variabel `$param1` yang tidak ada -> pakai `$id`.
