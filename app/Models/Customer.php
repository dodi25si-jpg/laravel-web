<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $primaryKey = 'customer_id';

    protected $fillable = [
        'first_name',
        'last_name',
        'birthday',
        'gender',
        'email',
        'phone',
    ];

    // 1 customer bisa menulis banyak ulasan (one-to-many)
    public function reviews()
    {
        return $this->hasMany(Review::class, 'customer_id', 'customer_id');
    }
}
