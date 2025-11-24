<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function guardiant()
    {
        return $this->hasOne(Guardiant::class);
    }
    public function picks()
    {
        return $this->hasMany(Pick::class);
    }
}
