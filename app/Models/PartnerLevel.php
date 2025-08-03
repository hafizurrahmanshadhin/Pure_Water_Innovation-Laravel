<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerLevel extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'min_units_sold',
        'max_units_sold',
        'discount_percentage',
    ];

    public function users(): HasMany {
        return $this->hasMany(User::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'name'                => 'string',
            'min_units_sold'      => 'integer',
            'max_units_sold'      => 'integer',
            'discount_percentage' => 'integer',
        ];
    }
}
