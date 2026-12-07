<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meeting extends Model
{
    protected $fillable = ['title', 'meeting_room_id', 'scheduled_at', 'duration', 'type', 'status', 'link', 'description'];

    protected $casts = ['scheduled_at' => 'datetime'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(MeetingRoom::class, 'meeting_room_id');
    }
}