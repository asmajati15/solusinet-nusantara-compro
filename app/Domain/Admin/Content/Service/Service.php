<?php

namespace App\Domain\Admin\Content\Service;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = "services";

    protected $primary_key = "id";

    protected $fillable = [
        'title',
        'description',
        'icon',
        'status',
    ];
}
