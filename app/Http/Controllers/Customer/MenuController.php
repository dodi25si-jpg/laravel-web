<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Katalog menu untuk pelanggan: SEARCH + FILTER kategori + SORT + PAGINATION.
 */
class MenuController extends Controller
{
    public function index(Request $request)
    {
        $keyword  = trim((string) $request->query('q', ''));
        $category = $request->query('category');
        $sort     = $request->query('sort', 'terbaru');

        $query = Product::with(['category', 'images'])->withAvg('reviews', 'rating');

        // Search: nama atau deskripsi mengandung kata kunci
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Filter kategori
        if ($category) {
            $query->where('category_id', $category);
        }

        // Urutkan
        match ($sort) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            'nama'     => $query->orderBy('name'),
            'rating'   => $query->orderByDesc('reviews_avg_rating')->orderBy('name'),
            default    => $query->latest('product_id'),
        };

        // Pagination 8 item/halaman, query string (q, category, sort) ikut terbawa ke halaman berikutnya
        $data['dataProduct']  = $query->paginate(8)->withQueryString();
        $data['dataCategory'] = Category::withCount('products')->orderBy('name')->get();
        $data['keyword']      = $keyword;
        $data['activeCat']    = $category;
        $data['sort']         = $sort;

        return view('customer.menu', $data);
    }
}
