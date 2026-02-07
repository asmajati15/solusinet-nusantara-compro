<?php

namespace App\Domain\Admin\Content\Subscription;

use App\Domain\Admin\Content\Product\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionRequest extends Model
{
    use HasFactory;

    protected $table = "subscription_requests";

    protected $primaryKey = "id";

    protected $fillable = [
        'user_id',
        'product_id',
        'name',
        'phone',
        'email',
        'address',
        'city',
        'district',
        'postal_code',
        'latitude',
        'longitude',
        'notes',
        'status',
        'active_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'active_at' => 'datetime',
    ];

    /**
     * Get the user that owns the subscription request.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product (package) for this subscription request.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
