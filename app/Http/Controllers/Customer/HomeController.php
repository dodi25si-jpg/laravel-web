<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Beranda pelanggan (setelah login): sapaan, statistik pesanan sendiri,
 * kategori, rekomendasi menu, dan pesanan terakhir.
 */
class HomeController extends Controller
{
    public function index()
    {
        $user     = auth()->user();
        $customer = $user->customerProfile();

        $orders = DB::table('orders')->where('customer_id', $customer->customer_id);

        // Statistik pesanan milik pelanggan yang login (Query Builder)
        $data['stat'] = [
            'total'  => (clone $orders)->count(),
            'active' => (clone $orders)->whereIn('status', ['Pending', 'Diproses'])->count(),
            'spent'  => (clone $orders)->where('status', '!=', 'Dibatalkan')->sum('total_price'),
        ];

        // Pesanan terakhir (JOIN orders + products)
        $data['recentOrders'] = DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.product_id')
            ->where('orders.customer_id', $customer->customer_id)
            ->select('orders.order_id', 'orders.quantity', 'orders.total_price', 'orders.status', 'orders.order_date', 'products.name as product_name')
            ->orderByDesc('orders.order_id')
            ->limit(4)
            ->get();

        // Kategori + jumlah menu (Eloquent withCount)
        $data['dataCategory'] = Category::withCount('products')->orderBy('name')->get();

        // Rekomendasi: menu ber-rating tertinggi yang stoknya masih ada (Eloquent withAvg + eager loading)
        $data['dataProduct'] = Product::with(['category', 'images'])
            ->withAvg('reviews', 'rating')
            ->where('stock', '>', 0)
            ->orderByDesc('reviews_avg_rating')
            ->latest('product_id')
            ->take(4)
            ->get();

        $data['firstName'] = explode(' ', trim($user->name))[0];

        return view('customer.home', $data);
    }
}
