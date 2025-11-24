<?php

namespace App\Models;

use App\Observers\PickObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([PickObserver::class])]
class Pick extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = ['sended' => 'boolean'];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
