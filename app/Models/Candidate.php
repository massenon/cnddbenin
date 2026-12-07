<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use Auditable;

    use HasFactory;

    /**
     * Colonnes de la table `candidates` écrites par les formulaires (front et admin).
     * `surname` et `firstname` sont NOT NULL : sans eux dans $fillable, Candidate::create() échouait.
     */
    protected $fillable = [
        'job_post_id', 'full_name', 'surname', 'firstname', 'email', 'phone',
        'cv_path', 'motivation_letter_path', 'diplomas_path', 'id_card_path',
        'experience_total', 'skills_json', 'source', 'status', 'notes',
    ];

    protected $casts = [
        'skills_json' => 'array',
        'experience_total' => 'integer',
    ];

    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(CandidateEducation::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(CandidateExperience::class);
    }
}
