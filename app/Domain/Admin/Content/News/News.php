<?php

namespace App\Domain\Admin\Content\News;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = "news";

    protected $primaryKey = "id";

    protected $fillable = [
        'image',
        'date',
        'category',
        'title',
        'slug',
        'status',
    ];
}

