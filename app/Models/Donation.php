<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use Auditable;

    use HasFactory;

    protected $fillable = [
        'donor_name',
        'donor_email',
        'donor_phone',
        'amount',
        'currency',
        'payment_method',
        'transaction_id',
        'project_id',
        'message',
        'status'
    ];

    /**
     * Relation : Une donation peut être liée à un projet spécifique.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}