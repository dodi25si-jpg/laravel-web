<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    // 1 produk bisa punya banyak ulasan (one-to-many)
    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id', 'product_id');
    }

    // 1 produk bisa punya banyak gambar (one-to-many)
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id');
    }
}
