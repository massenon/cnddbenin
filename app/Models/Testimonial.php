<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',      // Nom du donateur, bénéficiaire ou partenaire
        'position',  // Titre/Fonction (ex: "Producteur à Hlanzoun", "Bailleur de fonds")
        'content',   // Le corps du témoignage
        'photo',     // Chemin vers l'image de profil
        'rating',    // Note de 1 à 5
        'is_active', // Visibilité sur le site (booléen)
    ];

    /**
     * Les types de conversion (Casts) pour les attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'rating'    => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Scope pour ne récupérer que les témoignages actifs sur le front-end.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}