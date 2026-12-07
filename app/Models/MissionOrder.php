<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionOrder extends Model
{
    use Auditable;

    protected $fillable = [
        'team_member_id', 'destination', 'purpose', 'start_date', 
        'end_date', 'budget_allocated', 'status', 'report_path'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget_allocated' => 'decimal:2'
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'team_member_id');
    }
}