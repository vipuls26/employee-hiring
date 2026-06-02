<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class Skill extends Model
{
    public function user()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
