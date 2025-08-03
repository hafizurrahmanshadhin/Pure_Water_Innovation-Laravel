<?php

namespace App\Models;

use App\Models\MissionItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model {
    use HasFactory;

    protected $fillable = [
        'image',
        'description',
    ];

    public function missionItems(): HasMany {
        return $this->hasMany(MissionItem::class);
    }
}
