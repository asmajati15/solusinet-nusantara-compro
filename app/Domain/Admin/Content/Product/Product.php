<?php

namespace App\Domain\Admin\Content\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = "products";

    protected $primaryKey = "id";

    protected $fillable = [
        'name',
        'price',
        'icon',
        'features',
        'badge',
        'status',
    ];

    protected $casts = [
        'features' => 'array',
    ];
}
