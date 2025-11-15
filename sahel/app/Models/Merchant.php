<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    /** @use HasFactory<\Database\Factories\MerchantFactory> */
    use HasFactory;

    protected $guarded = [];

    public function entities()
    {
        return $this->hasMany(Entity::class);
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function operations()
    {
        return $this->hasMany(Operation::class);
    }
}
