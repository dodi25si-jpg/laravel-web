<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'name',
        'description',
    ];

    /** Emoji kategori untuk tampilan (chip kategori, dll). */
    public function emoji(): string
    {
        return match (strtolower($this->name)) {
            'makanan' => '🍛',
            'minuman' => '🥤',
            'snack'   => '🍟',
            default   => '🍽️',
        };
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'category_id');
    }
}
