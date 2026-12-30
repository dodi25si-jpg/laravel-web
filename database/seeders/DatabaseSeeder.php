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

        // ---- Menu kantin lengkap (makanan, minuman, snack) beserta gambar & deskripsi ----
        // Format: [nama, kategori, harga, stok, nama-file-gambar, deskripsi]
        $menu = [
            ['Nasi Goreng', 'Makanan', 15000, 40, 'nasi-goreng', 'Nasi goreng bumbu rempah dengan telur mata sapi, ayam suwir, dan acar segar.'],
            ['Mie Goreng Spesial', 'Makanan', 14000, 35, 'mie-goreng-spesial', 'Mie goreng wajan dengan sayuran, bakso, dan telur, dimasak dengan api besar.'],
            ['Ayam Geprek', 'Makanan', 17000, 30, 'ayam-geprek', 'Ayam crispy digeprek dengan sambal bawang pedas, disajikan bersama nasi hangat.'],
            ['Nasi Ayam Bakar', 'Makanan', 20000, 25, 'nasi-ayam-bakar', 'Ayam bakar bumbu kecap manis dengan lalapan, sambal terasi, dan nasi putih.'],
            ['Soto Ayam', 'Makanan', 15000, 30, 'soto-ayam', 'Soto kuah kuning gurih dengan suwiran ayam, soun, telur rebus, dan koya.'],
            ['Bakso Urat', 'Makanan', 16000, 30, 'bakso-urat', 'Bakso urat kenyal dengan mie, tahu, dan kuah kaldu sapi yang hangat.'],
            ['Nasi Uduk Komplit', 'Makanan', 16000, 25, 'nasi-uduk-komplit', 'Nasi uduk gurih dengan ayam goreng, tempe orek, bihun, dan sambal kacang.'],
            ['Mie Ayam Pangsit', 'Makanan', 13000, 40, 'mie-ayam-pangsit', 'Mie ayam lembut dengan topping ayam kecap, pangsit goreng, dan sawi.'],
            ['Es Teh Manis', 'Minuman', 5000, 100, 'es-teh-manis', 'Teh seduh segar dengan gula pas dan es batu, penghilang dahaga favorit.'],
            ['Es Jeruk Peras', 'Minuman', 8000, 60, 'es-jeruk-peras', 'Jeruk peras asli yang segar dan sedikit asam manis, disajikan dingin.'],
            ['Kopi Susu Gula Aren', 'Minuman', 14000, 50, 'kopi-susu-gula-aren', 'Espresso, susu segar, dan gula aren asli. Pas untuk menemani tugas kuliah.'],
            ['Jus Alpukat', 'Minuman', 15000, 40, 'jus-alpukat', 'Jus alpukat kental dengan susu cokelat, creamy dan mengenyangkan.'],
            ['Es Cendol Dawet', 'Minuman', 10000, 40, 'es-cendol-dawet', 'Cendol hijau, santan, dan gula merah cair di atas es serut.'],
            ['Teh Tarik', 'Minuman', 9000, 50, 'teh-tarik', 'Teh susu yang ditarik sampai berbusa, hangat atau dingin sesuai selera.'],
            ['Keripik Singkong', 'Snack', 8000, 60, 'keripik-singkong', 'Keripik singkong tipis, renyah, dan gurih dengan bumbu balado.'],
            ['Pisang Goreng Crispy', 'Snack', 10000, 50, 'pisang-goreng-crispy', 'Pisang kepok digoreng dengan tepung renyah, taburan keju dan cokelat.'],
            ['Risoles Mayo', 'Snack', 9000, 40, 'risoles-mayo', 'Risoles isi sayur, telur, dan smoked beef dengan saus mayo.'],
            ['Batagor Bandung', 'Snack', 14000, 30, 'batagor-bandung', 'Batagor goreng isi ikan tenggiri dengan saus kacang dan kecap.'],
            ['Tahu Crispy', 'Snack', 8000, 50, 'tahu-crispy', 'Tahu goreng tepung renyah di luar, lembut di dalam, dengan cabe garam.'],
            ['Donat Mini', 'Snack', 12000, 35, 'donat-mini', 'Sepuluh donat mini dengan topping gula halus, cokelat, dan keju.'],
        ];
        foreach ($menu as [$nama, $kat, $harga, $stok, $gambar, $deskripsi]) {
            $produk = Product::updateOrCreate(
                ['name' => $nama],
                ['category_id' => $kategori[$kat], 'description' => $deskripsi, 'price' => $harga, 'stock' => $stok]
            );

            // Gambar bawaan: public/assets-guest/menu/{slug}.svg.
            // Foto asli: taruh {slug}.jpg di folder yang sama (lihat ProductImage::url()).
            if ($produk->images()->count() === 0) {
                $produk->images()->create(['path' => 'assets-guest/menu/'.$gambar.'.svg']);
            }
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

        // Ulasan tambahan supaya rating di kartu menu terlihat bervariasi
        $ulasanTambahan = [
            ['Ayam Geprek', $budi, 5, 'Pedasnya mantap, ayamnya renyah banget.'],
            ['Ayam Geprek', $siti, 4, 'Sambalnya enak, porsi pas buat makan siang.'],
            ['Kopi Susu Gula Aren', $siti, 5, 'Kopinya wangi, manisnya pas.'],
            ['Donat Mini', $budi, 4, 'Empuk dan manis, cocok buat camilan.'],
            ['Soto Ayam', $budi, 5, 'Kuahnya hangat dan gurih.'],
            ['Jus Alpukat', $siti, 5, 'Kental dan creamy, favorit saya.'],
            ['Batagor Bandung', $budi, 4, 'Saus kacangnya enak.'],
            ['Mie Ayam Pangsit', $siti, 5, 'Mie-nya kenyal, pangsitnya renyah.'],
        ];
        foreach ($ulasanTambahan as [$nama, $cust, $rating, $komentar]) {
            $p = Product::where('name', $nama)->first();
            if ($p) {
                Review::firstOrCreate(
                    ['customer_id' => $cust->customer_id, 'product_id' => $p->product_id],
                    ['rating' => $rating, 'comment' => $komentar]
                );
            }
        }

        // ---- Data contoh untuk akun pelanggan demo (test@example.com / password) ----
        $demo = Customer::firstOrCreate(
            ['email' => 'test@example.com'],
            ['first_name' => 'Test', 'last_name' => 'User', 'gender' => 'Male', 'phone' => '081200000000']
        );

        if (DB::table('orders')->where('customer_id', $demo->customer_id)->count() === 0) {
            $ayam  = Product::where('name', 'Ayam Geprek')->first();
            $kopi  = Product::where('name', 'Kopi Susu Gula Aren')->first();
            $donat = Product::where('name', 'Donat Mini')->first();

            DB::table('orders')->insert([
                ['customer_id' => $demo->customer_id, 'product_id' => $ayam->product_id,  'quantity' => 2, 'total_price' => 34000, 'status' => 'Selesai',   'order_date' => now()->subDays(3)->toDateString(), 'created_at' => now()->subDays(3), 'updated_at' => now()->subDays(3)],
                ['customer_id' => $demo->customer_id, 'product_id' => $kopi->product_id,  'quantity' => 1, 'total_price' => 14000, 'status' => 'Diproses', 'order_date' => now()->subDay()->toDateString(),  'created_at' => now()->subDay(),   'updated_at' => now()->subDay()],
                ['customer_id' => $demo->customer_id, 'product_id' => $donat->product_id, 'quantity' => 1, 'total_price' => 12000, 'status' => 'Pending',  'order_date' => now()->toDateString(),            'created_at' => now(),            'updated_at' => now()],
            ]);
        }
    }
}
