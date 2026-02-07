<?php

namespace App\Domain\Admin\Content\Gallery;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = "galleries";

    protected $primaryKey = "id";

    protected $fillable = [
        'image',
        'title',
        'category',
        'status',
    ];
}

