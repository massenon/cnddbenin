<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\InterventionDomain;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Accès en lecture, mis en cache, aux paramètres PUBLICS du site.
 *
 * Remplace les `Setting::all()->pluck('value', 'key')` répétés (layout, header, footer,
 * composants Front) : une seule requête, mise en cache, invalidée automatiquement par
 * les événements saved/deleted des modèles Setting et InterventionDomain.
 *
 * Sécurité : seules les clés listées dans PUBLIC_KEYS sont exposées aux vues publiques.
 * Les valeurs sensibles (smtp_*, etc.) ne sortent jamais d'ici.
 */
final class SiteSettings
{
    public const SETTINGS_CACHE_KEY = 'site.settings';
    public const DOMAINS_CACHE_KEY = 'site.domains';

    /** Clés autorisées côté front public. */
    public const PUBLIC_KEYS = [
        'website_name',
        'website_url',
        'slogan',
        'address',
        'contact_email',
        'phone',
        'registration_number',
        'vision',
        'mission',
        'objectives',
        'keywords',
        'google_analytics_id',
        'socials',
        'logo',
        'favicon',
    ];

    /**
     * @return Collection<string, mixed> clé => valeur (déchiffrée), clés publiques uniquement
     */
    public static function all(): Collection
    {
        $data = Cache::rememberForever(self::SETTINGS_CACHE_KEY, function (): array {
            return Setting::query()
                ->whereIn('key', self::PUBLIC_KEYS)
                ->get()
                ->pluck('value', 'key')
                ->all();
        });

        return collect($data);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (! in_array($key, self::PUBLIC_KEYS, true)) {
            return $default;
        }

        return self::all()->get($key, $default);
    }

    /**
     * Domaines d'intervention (header, footer) triés, en cache.
     *
     * @return Collection<int, InterventionDomain>
     */
    public static function domains(): Collection
    {
        $rows = Cache::rememberForever(self::DOMAINS_CACHE_KEY, function (): array {
            return InterventionDomain::orderBy('order')->get()->toArray();
        });

        return collect($rows)->map(fn (array $row) => (new InterventionDomain())->forceFill($row));
    }

    public static function forgetSettings(): void
    {
        Cache::forget(self::SETTINGS_CACHE_KEY);
    }

    public static function forgetDomains(): void
    {
        Cache::forget(self::DOMAINS_CACHE_KEY);
    }
}
