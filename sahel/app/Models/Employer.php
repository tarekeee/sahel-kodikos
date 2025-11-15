<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    /** @use HasFactory<\Database\Factories\EmployerFactory> */
    use HasFactory;
    protected $guarded = [];

    // public function entities() {
    //     // return $this->hasMany( Entity::class,"employer_id","id");
    // }
}
