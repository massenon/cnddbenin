<?php

namespace App\Models;

use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class InterventionDomain extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image', 'icon', 'order'];

    /**
     * Le menu et le pied de page affichent la liste des domaines (cache SiteSettings::domains()).
     */
    protected static function booted(): void
    {
        static::saved(fn () => SiteSettings::forgetDomains());
        static::deleted(fn () => SiteSettings::forgetDomains());
    }

    /**
     * URL de l'image du domaine. Les données (seeder, anciens téléversements) référencent parfois un
     * fichier absent (ex. domains/default.jpg) : on affiche alors une image du site plutôt qu'une image cassée.
     */
    public function getImageUrlAttribute(): string
    {
        $path = (string) $this->image;

        if ($path !== '' && (is_file(public_path('storage/' . $path)) || Storage::disk('public')->exists($path))) {
            return asset('storage/' . $path);
        }

        return asset('assets/images/backgrounds/actions_cndd.webp');
    }
}
