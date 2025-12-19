<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Manufacturer extends Model
{
    // used -mrc to create a controller automatically
    public $timestamps = false;
    
    protected $fillable = [
        'name'
    ];

    // one to many relationship with product as a manufacturer can have mutiple products
    public function products() : HasMany {
        return $this->hasMany(Product::class);
    }

    use HasFactory;
}

