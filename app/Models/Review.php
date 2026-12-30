<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * ELOQUENT: satu model = satu tabel (reviews).
 * Relasi didefinisikan sebagai method, jadi bisa dipakai $review->customer, $review->product.
 */
class Review extends Model
{
    protected $table = 'reviews';

    protected $primaryKey = 'review_id';

    protected $fillable = [
        'customer_id',
        'product_id',
        'rating',
        'comment',
    ];

    // Ulasan ini ditulis oleh 1 customer  (many-to-one)
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    // Ulasan ini untuk 1 produk  (many-to-one)
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
