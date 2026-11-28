<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin (password di-hash otomatis oleh cast 'hashed').
        // updateOrCreate: aman dijalankan berulang & memastikan role-nya admin.
        User::updateOrCreate(
            ['email' => 'admin@kantinku.com'],
            ['name' => 'Administrator', 'password' => 'admin12345', 'role' => User::ROLE_ADMIN]
        );

        // Akun Pelanggan contoh untuk menguji login sebagai customer.
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password', 'role' => User::ROLE_CUSTOMER]
        );

        // Kategori awal supaya form Tambah Produk langsung bisa dipakai
        foreach (['Makanan', 'Minuman', 'Snack'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // ---- Data contoh untuk CRUD Pesanan (Query Builder) & Ulasan (Eloquent) ----
        $kategori = Category::pluck('category_id', 'name');

        $produk = [
            ['Nasi Goreng', 'Makanan', 15000, 40],
            ['Es Teh Manis', 'Minuman', 5000, 100],
            ['Keripik Singkong', 'Snack', 8000, 60],
        ];
        foreach ($produk as [$nama, $kat, $harga, $stok]) {
            Product::firstOrCreate(
                ['name' => $nama],
                ['category_id' => $kategori[$kat], 'price' => $harga, 'stock' => $stok]
            );
        }

        $customers = [
            ['Budi', 'Santoso', 'Male', 'budi@example.com', '081234567890'],
            ['Siti', 'Aminah', 'Female', 'siti@example.com', '081298765432'],
        ];
        foreach ($customers as [$fn, $ln, $gender, $email, $phone]) {
            Customer::firstOrCreate(
                ['email' => $email],
                ['first_name' => $fn, 'last_name' => $ln, 'birthday' => '2004-05-10', 'gender' => $gender, 'phone' => $phone]
            );
        }

        $budi = Customer::where('email', 'budi@example.com')->first();
        $siti = Customer::where('email', 'siti@example.com')->first();
        $nasi = Product::where('name', 'Nasi Goreng')->first();
        $teh  = Product::where('name', 'Es Teh Manis')->first();
        $keripik = Product::where('name', 'Keripik Singkong')->first();

        // Pesanan (insert pakai Query Builder, sama seperti OrderController)
        if (DB::table('orders')->count() === 0) {
            DB::table('orders')->insert([
                ['customer_id' => $budi->customer_id, 'product_id' => $nasi->product_id, 'quantity' => 2, 'total_price' => 30000, 'status' => 'Selesai',   'order_date' => now()->subDays(2)->toDateString(), 'created_at' => now(), 'updated_at' => now()],
                ['customer_id' => $siti->customer_id, 'product_id' => $teh->product_id,  'quantity' => 3, 'total_price' => 15000, 'status' => 'Diproses', 'order_date' => now()->subDay()->toDateString(),  'created_at' => now(), 'updated_at' => now()],
                ['customer_id' => $siti->customer_id, 'product_id' => $keripik->product_id, 'quantity' => 1, 'total_price' => 8000, 'status' => 'Pending', 'order_date' => now()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Ulasan (pakai Eloquent)
        if (Review::count() === 0) {
            Review::create(['customer_id' => $budi->customer_id, 'product_id' => $nasi->product_id, 'rating' => 5, 'comment' => 'Porsinya pas dan rasanya enak, pasti pesan lagi!']);
            Review::create(['customer_id' => $siti->customer_id, 'product_id' => $teh->product_id,  'rating' => 4, 'comment' => 'Segar, manisnya pas.']);
            Review::create(['customer_id' => $siti->customer_id, 'product_id' => $keripik->product_id, 'rating' => 5, 'comment' => 'Renyah dan gurih.']);
        }
    }
}
