<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateEducation extends Model
{
    // Nom explicite : « education » est indénombrable pour le pluriel automatique de Laravel.
    protected $table = 'candidate_educations';

    protected $fillable = ['candidate_id', 'diploma_title', 'option', 'year_start', 'year_end', 'school_name'];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
