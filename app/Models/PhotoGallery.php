<?php

namespace App\Models;

use App\Models\Contact;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotoGallery extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'image',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'product_id' => 'integer',
            'contact_id' => 'integer',
            'image'      => 'string',
        ];
    }

    public function product(): BelongsTo {
        return $this->belongsTo(Product::class);
    }

    public function contact(): BelongsTo {
        return $this->belongsTo(Contact::class);
    }
}
