<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Redimensionne et recompresse les images téléversées (GD), sans changer le format ni l'extension :
 * les chemins déjà enregistrés en base restent valides.
 *
 * - largeur maximale paramétrable (jamais d'agrandissement) ;
 * - orientation EXIF corrigée puis métadonnées supprimées (donc aussi la géolocalisation) ;
 * - le fichier d'origine n'est remplacé que si le résultat est plus léger.
 */
class ImageOptimizer
{
    public const QUALITY = 82;

    /** Largeurs des copies WebP allégées (srcset) ; créées seulement si l'original est plus large. */
    public const VARIANT_WIDTHS = [420, 640, 860];

    /** Enregistre un fichier envoyé sur le disque public, puis l'optimise. Retourne le chemin relatif. */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600): string
    {
        $path = $file->store($directory, 'public');
        $absolute = Storage::disk('public')->path($path);
        $this->optimize($absolute, $maxWidth);
        $this->variants($absolute);

        return $path;
    }

    /**
     * Optimise un fichier image en place. Retourne le nombre d'octets gagnés (0 si rien n'a changé).
     */
    public function optimize(string $absolutePath, int $maxWidth = 1600): int
    {
        if (! function_exists('imagecreatetruecolor') || ! is_file($absolutePath)) {
            return 0;
        }
        $info = @getimagesize($absolutePath);
        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return 0;
        }

        [$width, $height, $type] = $info;
        $before = (int) filesize($absolutePath);
        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($absolutePath),
            IMAGETYPE_PNG => @imagecreatefrompng($absolutePath),
            default => @imagecreatefromwebp($absolutePath),
        };
        if (! $source) {
            return 0;
        }

        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($absolutePath)['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
            if ($angle !== 0 && ($rotated = imagerotate($source, $angle, 0))) {
                $source = $rotated;
                [$width, $height] = [imagesx($source), imagesy($source)];
            }
        }

        $targetWidth = min($width, $maxWidth);
        $targetHeight = (int) round($height * ($targetWidth / $width));
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($type !== IMAGETYPE_JPEG) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        }
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, imagesx($source), imagesy($source));

        $temporary = $absolutePath . '.opt';
        match ($type) {
            IMAGETYPE_JPEG => (function () use ($canvas, $temporary) {
                imageinterlace($canvas, true);
                imagejpeg($canvas, $temporary, self::QUALITY);
            })(),
            IMAGETYPE_PNG => imagepng($canvas, $temporary, 9),
            default => imagewebp($canvas, $temporary, self::QUALITY),
        };

        $after = is_file($temporary) ? (int) filesize($temporary) : 0;
        if ($after > 0 && $after < $before) {
            rename($temporary, $absolutePath);

            return $before - $after;
        }
        @unlink($temporary);

        return 0;
    }

    /** Chemin d'une variante : « photo.jpg » + 420 => « photo-420w.webp ». */
    public static function variantPath(string $path, int $width): string
    {
        return preg_replace('/\.[A-Za-z0-9]+$/', '', $path) . '-' . $width . 'w.webp';
    }

    /**
     * Crée les copies WebP réduites (420, 640 et 860 px) d'une image, pour le srcset des cartes et vignettes.
     * Les variantes existantes à jour sont conservées. Retourne les largeurs réellement présentes.
     *
     * @return list<int>
     */
    public function variants(string $absolutePath): array
    {
        if (! function_exists('imagewebp') || ! is_file($absolutePath) || preg_match('/-\d+w\.webp$/', $absolutePath)) {
            return [];
        }
        $info = @getimagesize($absolutePath);
        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return [];
        }
        $source = null;
        $made = [];
        foreach (self::VARIANT_WIDTHS as $width) {
            if ($info[0] <= $width) {
                continue;
            }
            $target = self::variantPath($absolutePath, $width);
            // Une variante qui n'allège pas l'original (image déjà très compressée) est inutile : le navigateur la
            // choisirait pour rien. On la supprime et on passe à la suivante.
            if (is_file($target) && filesize($target) >= (int) filesize($absolutePath) * 0.9) {
                @unlink($target);
                continue;
            }
            if (! is_file($target) || filemtime($target) < filemtime($absolutePath)) {
                $source ??= match ($info[2]) {
                    IMAGETYPE_JPEG => @imagecreatefromjpeg($absolutePath),
                    IMAGETYPE_PNG => @imagecreatefrompng($absolutePath),
                    default => @imagecreatefromwebp($absolutePath),
                };
                if (! $source) {
                    return [];
                }
                $height = (int) round($info[1] * ($width / $info[0]));
                $canvas = imagecreatetruecolor($width, $height);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
                imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));
                imagewebp($canvas, $target, 76);
                if (is_file($target) && filesize($target) >= (int) filesize($absolutePath) * 0.9) {
                    @unlink($target);
                    continue;
                }
            }
            $made[] = $width;
        }

        return $made;
    }
}
