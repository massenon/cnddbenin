<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PrivateFileStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Téléchargement authentifié des fichiers sensibles (RH, recrutement, missions).
 */
class PrivateFileController extends Controller
{
    /** Dossiers autorisés et rôles requis (en plus de « admin », toujours autorisé). */
    private const FOLDERS = [
        'recruitment/' => ['manager'],
        'cvs/' => ['manager'],
        'letters/' => ['manager'],
        'ids/' => ['manager'],
        'contracts/' => ['manager'],
        'hr/' => ['manager'],
        'documents/admin/' => ['manager'],
        // Missions terrain : accessible à tout compte connecté.
        'missions/' => ['manager', 'staff', 'volunteer_lead'],
    ];

    public function show(Request $request, string $path): StreamedResponse
    {
        abort_unless(PrivateFileStorage::isSafePath($path), 404);

        $allowedRoles = null;
        foreach (self::FOLDERS as $prefix => $roles) {
            if (str_starts_with($path, $prefix)) {
                $allowedRoles = $roles;
                break;
            }
        }
        abort_if($allowedRoles === null, 404);

        $user = $request->user();
        abort_unless($user && $user->status && ($user->role === 'admin' || in_array($user->role, $allowedRoles, true)), 403);

        $disk = PrivateFileStorage::resolveDisk($path);
        abort_if($disk === null, 404);

        $mime = Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream';
        $inline = $mime === 'application/pdf' || in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true);

        return Storage::disk($disk)->response($path, basename($path), [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ], $inline ? 'inline' : 'attachment');
    }
}
