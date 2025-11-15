<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    /** @use HasFactory<\Database\Factories\RiskScoreFactory> */
    use HasFactory;

    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

}
