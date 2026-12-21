<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Pelanggan memberi ulasan untuk menu yang pesanannya sudah Selesai. */
class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'rating'     => 'required|integer|between:1,5',
            'comment'    => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'rating.between'  => 'Rating harus antara 1 sampai 5.',
            'comment.max'     => 'Komentar maksimal 500 karakter.',
        ]);

        $customer = $request->user()->customerProfile();

        $sudahSelesai = DB::table('orders')
            ->where('customer_id', $customer->customer_id)
            ->where('product_id', $request->product_id)
            ->where('status', 'Selesai')
            ->exists();

        if (! $sudahSelesai) {
            return back()->with('error', 'Ulasan hanya bisa diberikan untuk menu dengan pesanan yang sudah selesai.');
        }

        // 1 pelanggan = 1 ulasan per menu (kirim ulang akan memperbarui)
        Review::updateOrCreate(
            ['customer_id' => $customer->customer_id, 'product_id' => $request->product_id],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return back()->with('success', 'Terima kasih! Ulasan Anda sudah tersimpan.');
    }
}
