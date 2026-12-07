<?php

declare(strict_types=1);

namespace App\Livewire\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Remplacement d'un fichier téléversé : stocke le nouveau, supprime l'ancien, renvoie le chemin à enregistrer.
 */
trait HandlesImageUpload
{
    /**
     * @param  UploadedFile|object|null  $upload  fichier Livewire (TemporaryUploadedFile) ou null
     * @param  string|null  $current  chemin actuellement enregistré en base
     */
    protected function replaceUpload(mixed $upload, ?string $current, string $directory, string $disk = 'public'): ?string
    {
        if (!$upload) {
            return $current;
        }

        $path = $upload->store($directory, $disk);

        if ($current && $current !== $path) {
            Storage::disk($disk)->delete($current);
        }

        return $path;
    }

    /** Suppression sûre d'un fichier (chemin vide ou absent toléré). */
    protected function deleteUpload(?string $path, string $disk = 'public'): void
    {
        if ($path) {
            Storage::disk($disk)->delete($path);
        }
    }
}
