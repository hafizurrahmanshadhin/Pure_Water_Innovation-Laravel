<?php

namespace App\Models;

use App\Models\PhotoGallery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'phone_number',
        'city',
        'postal_code',
        'house_address',
        'user_type',
        'property_consult',
        'interested_in',
        'problems',
        'appointment_schedule',
        'notes',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'firstName'            => 'string',
        'lastName'             => 'string',
        'email'                => 'string',
        'phone_number'         => 'string',
        'city'                 => 'string',
        'postal_code'          => 'string',
        'house_address'        => 'string',
        'user_type'            => 'string',
        'property_consult'     => 'string',
        'interested_in'        => 'array',
        'problems'             => 'array',
        'appointment_schedule' => 'datetime',
        'notes'                => 'string',
    ];

    public function photoGalleries(): HasMany {
        return $this->hasMany(PhotoGallery::class);
    }
}
