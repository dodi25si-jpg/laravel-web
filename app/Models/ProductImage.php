<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';

    protected $primaryKey = 'image_id';

    protected $fillable = ['product_id', 'path'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    /** URL publik gambar: storage/product-images/xxx.jpg */
    public function url(): string
    {
        // Gambar bawaan menu (seeder) ada di public/assets-guest/menu, bukan di storage
        if (str_starts_with($this->path, 'assets-guest/')) {
            // Kalau ada foto asli (.jpg) dengan nama yang sama, pakai itu daripada ilustrasi .svg
            $foto = preg_replace('/\.svg$/', '.jpg', $this->path);

            return asset(is_file(public_path($foto)) ? $foto : $this->path);
        }

        return asset('storage/'.$this->path);
    }
}
