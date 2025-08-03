<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\Order;
use App\Models\PhotoGallery;
use App\Models\ProductDetail;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category',
        'title',
        'feature_image',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'user_id'       => 'integer',
            'category'      => 'string',
            'title'         => 'string',
            'feature_image' => 'string',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function productDetail(): HasOne {
        return $this->hasOne(ProductDetail::class);
    }

    public function photoGalleries(): HasMany {
        return $this->hasMany(PhotoGallery::class);
    }

    public function reviews(): HasMany {
        return $this->hasMany(Review::class);
    }

    public function rating(): float {
        $reviews = $this->reviews;
        if ($reviews->isEmpty()) {
            return 0.0;
        }

        return $reviews->average('rating');
    }

    public function carts(): HasMany {
        return $this->hasMany(Cart::class);
    }

    public function orders(): HasMany {
        return $this->hasMany(Order::class);
    }
}
