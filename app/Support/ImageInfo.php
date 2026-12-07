<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Dimensions réelles d'une image du site, pour les attributs width/height des balises <img>
 * (le navigateur réserve la place avant le chargement : pas de décalage de mise en page).
 */
class ImageInfo
{
    /**
     * @param string $path chemin relatif à public/ (ex. « storage/partners/logo.png ») ou à storage/app/public
     */
    public static function attrs(?string $path): string
    {
        if (! $path) {
            return '';
        }
        $path = ltrim(preg_replace('#^https?://[^/]+/#', '', $path), '/');
        $candidates = [public_path($path), storage_path('app/public/' . preg_replace('#^storage/#', '', $path))];
        foreach ($candidates as $file) {
            if (is_file($file)) {
                $size = Cache::remember('imgsize:' . md5($file . filemtime($file)), 86400, function () use ($file) {
                    $info = @getimagesize($file);

                    return $info ? [$info[0], $info[1]] : null;
                });

                return $size ? sprintf('width="%d" height="%d"', $size[0], $size[1]) : '';
            }
        }

        return '';
    }

    /**
     * srcset + sizes à partir des variantes WebP créées par ImageOptimizer (480 et 800 px) ;
     * vide si aucune variante n'existe (l'attribut src d'origine sert alors seul).
     * Fonctionne pour les téléversements (« storage/... ») et pour les images du thème (« assets/... »).
     */
    public static function srcset(?string $path, string $sizes = '(max-width: 576px) 100vw, 400px'): string
    {
        $value = self::srcsetValue($path);

        return $value === '' ? '' : sprintf('srcset="%s" sizes="%s"', $value, $sizes);
    }

    /** Valeur seule de l'attribut srcset (pour <link rel="preload" imagesrcset="…">). */
    public static function srcsetValue(?string $path): string
    {
        if (! $path) {
            return '';
        }
        $path = ltrim(preg_replace('#^https?://[^/]+/#', '', $path), '/');
        $isUpload = str_starts_with($path, 'storage/');
        $relative = $isUpload ? substr($path, 8) : $path;
        $locate = fn (string $rel): ?string => collect($isUpload
            ? [public_path('storage/' . $rel), storage_path('app/public/' . $rel)]
            : [public_path($rel)])->first(fn ($f) => is_file($f));

        $parts = [];
        foreach (ImageOptimizer::VARIANT_WIDTHS as $width) {
            $variant = ImageOptimizer::variantPath($relative, $width);
            if ($locate($variant)) {
                $parts[] = asset(($isUpload ? 'storage/' : '') . $variant) . ' ' . $width . 'w';
            }
        }
        if ($parts === []) {
            return '';
        }
        $original = $locate($relative);
        $info = $original ? @getimagesize($original) : null;
        if ($info) {
            $parts[] = asset(($isUpload ? 'storage/' : '') . $relative) . ' ' . $info[0] . 'w';
        }

        return implode(', ', $parts);
    }
}
