<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bike extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'price',
        'engine',
        'top_speed',
        'rating',
        'image',
        'alt',
        'description',
        'is_featured',
        'is_showcase',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_showcase' => 'boolean',
        'price' => 'decimal:2',
    ];
}
