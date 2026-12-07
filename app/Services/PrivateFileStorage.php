<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Stockage des fichiers sensibles (CV, pièces d'identité, contrats, démissions, ordres de mission...).
 *
 * Les fichiers sont écrits sur le disque « local » (storage/app/private), non servi par le serveur web,
 * et ne sont lisibles que via PrivateFileController (route authentifiée).
 *
 * Compatibilité : les anciens enregistrements pointent vers des fichiers du disque « public ».
 * exists()/delete()/resolveDisk() regardent donc les deux disques.
 */
class PrivateFileStorage
{
    public const DISK = 'local';
    public const LEGACY_DISK = 'public';

    /** Enregistre un fichier téléversé sur le disque privé et retourne son chemin relatif. */
    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, self::DISK);
    }

    /** Disque contenant le fichier (privé en priorité, puis ancien disque public), ou null. */
    public static function resolveDisk(?string $path): ?string
    {
        if (!self::isSafePath($path)) {
            return null;
        }

        foreach ([self::DISK, self::LEGACY_DISK] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }

    /** Supprime le fichier où qu'il se trouve (privé ou ancien disque public). */
    public static function delete(?string $path): void
    {
        if (!self::isSafePath($path)) {
            return;
        }

        foreach ([self::DISK, self::LEGACY_DISK] as $disk) {
            Storage::disk($disk)->delete($path);
        }
    }

    /** URL authentifiée de téléchargement. */
    public static function url(?string $path): string
    {
        return $path ? route('admin.files.private', ['path' => $path]) : '#';
    }

    /** Refuse chemins absolus, remontées de répertoire, octets nuls et séparateurs Windows. */
    public static function isSafePath(?string $path): bool
    {
        if ($path === null || $path === '' || strlen($path) > 500) {
            return false;
        }

        if (str_contains($path, chr(0)) || str_contains($path, chr(92)) || str_starts_with($path, '/')) {
            return false;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return false;
            }
        }

        return true;
    }
}
