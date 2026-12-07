<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Sert les images de contenu envoyées via l'admin quand elles existent dans storage/app/public mais pas
 * (encore) dans public/storage.
 *
 * Contexte : sur cet hébergement, public/storage est un vrai dossier (copie) et non un lien symbolique.
 * Les fichiers téléversés après la copie atterrissent dans storage/app/public et n'étaient pas servis
 * (images cassées). Le serveur web sert directement les fichiers présents dans public/storage ; cette route
 * n'est atteinte que pour les fichiers ABSENTS de public/storage.
 *
 * Sécurité : liste blanche de dossiers de contenu public et d'extensions d'images ; aucun dossier de
 * documents RH (cvs, ids, contrats, démissions, documents...) n'est servi par cette route.
 */
class PublicStorageController extends Controller
{
    private const FOLDERS = ['sliders', 'blog', 'events', 'domains', 'partners', 'projects', 'galleries', 'pages', 'settings', 'testimonials', 'team', 'workshops'];

    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif', 'ico'];

    public function show(string $path): BinaryFileResponse
    {
        $path = ltrim(str_replace(chr(92), '/', $path), '/');
        $segments = explode('/', $path);

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // Un seul niveau de dossier autorisé, sans remontée de chemin ni segment caché.
        abort_unless(
            count($segments) >= 2
                && in_array($segments[0], self::FOLDERS, true)
                && in_array($extension, self::EXTENSIONS, true)
                && ! str_contains($path, '..')
                && ! str_contains($path, "\0"),
            404
        );

        $root = realpath(storage_path('app/public'));
        $file = $root ? realpath($root . DIRECTORY_SEPARATOR . $path) : false;

        // Le fichier résolu doit rester dans storage/app/public.
        abort_unless($file && is_file($file) && str_starts_with($file, $root . DIRECTORY_SEPARATOR), 404);

        return response()->file($file, ['Cache-Control' => 'public, max-age=2592000']);
    }
}
