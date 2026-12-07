<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workshop extends Model
{
    protected $fillable = [
        'title', 'description', 'date_start', 'location', 
        'gallery', 'intervention_domain_id'
    ];

    protected $casts = [
        'date_start' => 'datetime',
        'gallery' => 'array'
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(InterventionDomain::class, 'intervention_domain_id');
    }
}