<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'event_date', 'location', 'type', 'banner', 'is_published'];

    protected $casts = [
        'event_date' => 'datetime',
        'is_published' => 'boolean'
    ];
}