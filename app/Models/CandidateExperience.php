<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateExperience extends Model
{
    protected $table = 'candidate_experiences';

    protected $fillable = ['candidate_id', 'company', 'post_title', 'tasks', 'results', 'year_start', 'year_end', 'is_current'];

    protected $casts = ['is_current' => 'boolean'];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
