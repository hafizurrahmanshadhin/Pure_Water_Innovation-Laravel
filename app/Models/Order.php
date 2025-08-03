<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model {
    use HasFactory;
    protected $fillable = [
        'transaction_id',
        'user_id',
        'product_id',
        'product_price',
        'quantity',
        'discount_percentage',
        'payed_amount',
        'currency',
        'payment_status',
        'notes',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'transaction_id'      => 'integer',
            'user_id'             => 'integer',
            'product_id'          => 'integer',
            'product_price'       => 'decimal:2',
            'quantity'            => 'integer',
            'discount_percentage' => 'decimal:2',
            'payed_amount'        => 'decimal:2',
            'currency'            => 'string',
            'payment_status'      => 'string',
            'notes'               => 'string',
        ];
    }

    public function transaction(): BelongsTo {
        return $this->belongsTo(Transaction::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo {
        return $this->belongsTo(Product::class);
    }
}
