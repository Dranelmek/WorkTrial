<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    // used -mrc to create a controller automatically
    public $timestamps = false;

    protected $fillable = [
        'name'
    ];

    // one to many relationship with product as multiple product can be made from theh same material
    public function products() : HasMany {
        return $this->hasMany(Product::class);
    }

    use HasFactory;
}
