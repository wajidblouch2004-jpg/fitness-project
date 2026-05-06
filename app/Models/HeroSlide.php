<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $table = 'hero_slides';

    protected $fillable = [
        'subtitle', 'title', 'description',
        'btn1_text', 'btn1_url', 'btn2_text', 'btn2_url',
        'image', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'integer',
        'sort_order' => 'integer',
    ];
}