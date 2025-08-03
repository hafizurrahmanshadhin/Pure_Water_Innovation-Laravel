<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductDetail extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'price',
        'feature_details',
        'product_details',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'product_id'      => 'integer',
            'price'           => 'decimal:2',
            'feature_details' => 'string',
            'product_details' => 'string',
        ];
    }

    public function product(): BelongsTo {
        return $this->belongsTo(Product::class);
    }
}
