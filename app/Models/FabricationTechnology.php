<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricationTechnology extends Model {
    use HasFactory;

    protected $fillable = [
        'video',
        'description',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array {
        return [
            'video'       => 'string',
            'description' => 'string',
        ];
    }
}
