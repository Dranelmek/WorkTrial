<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    // used -mrc to create a controller automatically
    public $timestamps = false;

    protected $fillable = [
        'name',
        'manufacturer_id',
        'material_id',
        'colour',
        'size',
        'price',
        'imageUrl',
    ];

    // many to one relationship to manufacturer as multiple products can belong to a single manufacturer 
    public function manufacturer() : BelongsTo {
        return $this->belongsTo(Manufacturer::class);
    }

    // many to one relationship to manufacturer as multiple products can belong to a single manufacturer 
    public function material() : BelongsTo {
        return $this->belongsTo(Material::class);
    }

    use HasFactory;
}
