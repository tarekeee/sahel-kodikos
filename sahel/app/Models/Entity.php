<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    /** @use HasFactory<\Database\Factories\EntityFactory> */
    use HasFactory;
    protected $guarded = [];

    public function merchant() { return $this->belongsTo(Merchant::class); }
    public function operations() { return $this->hasMany(Operation::class); }
    // public function documents() { return $this->hasMany(Document::class); }
    public function riskScore() { return $this->hasOne(RiskScore::class); }

}
