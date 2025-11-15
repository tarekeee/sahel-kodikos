<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCategory extends Model
{
     /** @use HasFactory<\Database\Factories\JobCategoryFactory> */
     use HasFactory;
    // public function entities()
    // {
    //     return $this->hasMany(Entity::class,"job_category_id","id");
    // }
}
