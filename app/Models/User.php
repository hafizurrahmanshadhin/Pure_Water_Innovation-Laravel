<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\CompanyInformation;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\PartnerLevel;
use App\Models\Product;
use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'terms_and_policy'  => 'boolean',
        ];
    }

    public function partnerLevel(): BelongsTo {
        return $this->belongsTo(PartnerLevel::class);
    }

    public function products(): HasMany {
        return $this->hasMany(Product::class);
    }

    public function companyInformation(): HasOne {
        return $this->hasOne(CompanyInformation::class);
    }

    public function carts(): HasMany {
        return $this->hasMany(Cart::class);
    }

    public function reviews(): HasMany {
        return $this->hasMany(Review::class);
    }

    public function transactions(): HasMany {
        return $this->hasMany(Transaction::class);
    }

    public function orders(): HasMany {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany {
        return $this->hasMany(Invoice::class);
    }
}
