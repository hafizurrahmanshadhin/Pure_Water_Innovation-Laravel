<?php

namespace App\Models;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model {
    use HasFactory;
    protected $fillable = [
        'user_id',
        'transaction_id',
        'amount',
        'currency',
        'payment_status',
        'payment_method',
        'name',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'user_id'        => 'integer',
            'transaction_id' => 'string',
            'amount'         => 'decimal:2',
            'currency'       => 'string',
            'status'         => 'string',
            'payment_method' => 'string',
            'name'           => 'string',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    /**
     * Count transactions for a specific user where status is 'paid'
     * within the last six months.
     *
     * @param int $userId
     * @return int
     */
    public static function countTransection($userId) {
        return self::where('user_id', $userId)
            ->where('status', 'paid')
            ->whereBetween('created_at', [Carbon::now()->subMonths(6), Carbon::now()])
            ->count();
    }

    public function orders(): HasMany {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany {
        return $this->hasMany(Invoice::class);
    }
}
