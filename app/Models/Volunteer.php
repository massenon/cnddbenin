<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Volunteer extends Model
{
    protected $fillable = ['full_name', 'email', 'phone', 'address', 'skills', 'status', 'joined_at'];

    protected $casts = ['joined_at' => 'date'];

    public function assignedResources(): MorphMany
    {
        return $this->morphMany(MaterialResource::class, 'assignee');
    }
}