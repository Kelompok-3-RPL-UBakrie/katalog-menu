<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'name', 'category', 'badge', 'tags', 'price',
        'status', 'description', 'image',
        'gofood_url', 'grabfood_url', 'shopeefood_url'
    ];

    protected $casts = [
        'tags' => 'array',
    ];
}