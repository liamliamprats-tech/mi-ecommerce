<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'sku', 'price', 'compare_price', 'stock', 'active', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2'
    ];
}
