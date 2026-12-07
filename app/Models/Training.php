<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = ['title', 'description', 'trainer_name', 'start_date', 'end_date', 'location', 'max_participants'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];
}