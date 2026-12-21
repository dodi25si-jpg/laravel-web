<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    // Home  ( / )
    public function index()
    {
        // QUERY BUILDER: pesanan terbaru (JOIN orders + customers + products)
        $data['dataOrder'] = DB::table('orders')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('products', 'orders.product_id', '=', 'products.product_id')
            ->select(
                'orders.order_id',
                'orders.quantity',
                'orders.total_price',
                'orders.status',
                'orders.order_date',
                'customers.first_name',
                'products.name as product_name'
            )
            ->orderByDesc('orders.order_date')
            ->orderByDesc('orders.order_id')
            ->limit(6)
            ->get();

        // ELOQUENT: ulasan terbaru + relasi customer & product (eager loading)
        $data['dataReview'] = Review::with(['customer', 'product'])
            ->latest()
            ->take(6)
            ->get();

        // ELOQUENT: menu + kategori + gambar + rata-rata rating (eager loading, hindari N+1)
        // Diurutkan dari rating tertinggi, lalu menu terbaru.
        $data['dataProduct'] = Product::with(['category', 'images'])
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->latest('product_id')
            ->take(12)
            ->get();

        // ELOQUENT: kategori + jumlah menu (untuk tombol filter)
        $data['dataCategory'] = Category::withCount('products')->orderBy('name')->get();

        // Angka ringkas di bawah hero (data asli dari database)
        $data['stat'] = [
            'menu'   => Product::count(),
            'order'  => DB::table('orders')->count(),
            'rating' => round((float) Review::avg('rating'), 1),
        ];

        return view('guest.home', $data);
    }

    // Halaman Login  ( /auth )
    public function login()
    {
        return view('guest.login');
    }

    // Halaman Register  ( /register )
    public function register()
    {
        return view('guest.register');
    }
}
