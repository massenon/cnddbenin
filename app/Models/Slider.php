<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'description', 
        'btn1_text', 'btn1_link', 
        'btn2_text', 'btn2_link', 
        'order', 'is_active', 'image'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}