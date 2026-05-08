<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    protected $fillable = [
        'name',
        'phone',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class)
            ->withPivot('completed_at')
            ->withTimestamps();
    }
}
