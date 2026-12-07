<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPost extends Model
{
    protected $fillable = ['title', 'slug', 'department_id', 'job_type', 'location', 'description', 'status', 'deadline'];

    protected $casts = ['deadline' => 'date'];

    /** Identifiant public pour l'URL : slug, ou id tant que la migration n'est pas passée. */
    public function getPublicSlugAttribute(): string
    {
        return (string) ($this->attributes['slug'] ?? '') !== '' ? (string) $this->attributes['slug'] : (string) $this->id;
    }

    /** Retrouve une offre par slug, puis par ancien id numérique. */
    public static function findByPublicSlug(string $slug): ?self
    {
        $query = static::with('department');

        try {
            $found = (clone $query)->where('slug', $slug)->first();
            if ($found) {
                return $found;
            }
        } catch (\Illuminate\Database\QueryException) {
            // Colonne « slug » pas encore migrée.
        }

        return ctype_digit($slug) ? (clone $query)->whereKey((int) $slug)->first() : null;
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }
}