<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MaterialResource extends Model
{
    protected $fillable = [
        'name', 'reference', 'category', 'source', 'quantity', 
        'condition', 'assignee_type', 'assignee_id', 'assigned_at'
    ];

    protected $casts = ['assigned_at' => 'datetime'];

    /** Relation polymorphique (Staff ou Volontaire) */
    public function assignee(): MorphTo
    {
        return $this->morphTo();
    }
}