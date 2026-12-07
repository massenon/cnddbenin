<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeetingRoom extends Model
{
    protected $fillable = ['name', 'location', 'capacity', 'description', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }
}