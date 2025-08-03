<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyInformation extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'companyName',
        'firstName',
        'lastName',
        'email',
        'phone_number',
        'vat_id_number',
        'city',
        'postal_code',
        'house_address',
        'special_instructions',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'user_id'              => 'integer',
            'companyName'          => 'string',
            'firstName'            => 'string',
            'lastName'             => 'string',
            'email'                => 'string',
            'phone_number'         => 'string',
            'vat_id_number'        => 'string',
            'city'                 => 'string',
            'postal_code'          => 'string',
            'house_address'        => 'string',
            'special_instructions' => 'string',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
