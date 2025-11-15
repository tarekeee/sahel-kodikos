<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    /** @use HasFactory<\Database\Factories\OperationFactory> */
    use HasFactory;
    protected $guarded = [];
    public function entity() { return $this->belongsTo(Entity::class); }
    public function merchant() { return $this->belongsTo(Merchant::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function installments() { return $this->hasMany(Installment::class); }
}
