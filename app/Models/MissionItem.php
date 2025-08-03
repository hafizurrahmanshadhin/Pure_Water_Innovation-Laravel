<?php

namespace App\Models;

use App\Models\Mission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionItem extends Model {
    use HasFactory;

    protected $fillable = [
        'mission_id',
        'title',
        'short_description',
    ];

    public function mission(): BelongsTo {
        return $this->belongsTo(Mission::class);
    }
}
