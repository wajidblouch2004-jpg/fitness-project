<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // Sabhi fields ko yahan list karna zaroori hai
    protected $fillable = [
        'title',
        'short_description',
        'full_description',
        'trainer_name',
        'day',
        'time',
        'sort_order',
        'is_active',
    ];
}