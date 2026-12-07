<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'project_number', 'type', 'amount_ht', 'amount_ttc', 
        'intervention_zones', 'description', 'objectives', 
        'start_date', 'end_date', 'thumbnail', 'gallery', 'partner_id', 'status'
    ];

    protected $casts = [
        'intervention_zones' => 'array',
        'gallery' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Identifiant public pour l'URL : le slug, ou (avant la migration / pour les anciennes lignes)
     * le numéro de projet.
     */
    public function getPublicSlugAttribute(): string
    {
        return (string) ($this->attributes['slug'] ?? '') !== '' ? (string) $this->attributes['slug'] : (string) $this->project_number;
    }

    /**
     * Retrouve un projet par slug, puis par ancien identifiant (numéro de projet, ou id numérique).
     * Un id n'est testé que si la valeur est entièrement numérique (évite « 1abc » = id 1 sous MySQL).
     */
    public static function findByPublicSlug(string $slug): ?self
    {
        $query = static::with(['category', 'partner']);

        try {
            $found = (clone $query)->where('slug', $slug)->first();
            if ($found) {
                return $found;
            }
        } catch (\Illuminate\Database\QueryException) {
            // Colonne « slug » pas encore migrée : on retombe sur les anciens identifiants.
        }

        $found = (clone $query)->where('project_number', $slug)->first();
        if (! $found && ctype_digit($slug)) {
            $found = (clone $query)->whereKey((int) $slug)->first();
        }

        return $found;
    }

    public function partner(): BelongsTo {
        return $this->belongsTo(Partner::class);
    }

    /** Relation vers les matériels donnés/achetés pour ce projet */
    public function materials(): HasMany {
        return $this->hasMany(MaterialResource::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}