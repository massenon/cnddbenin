<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Slugs d'URL uniques et STABLES.
 *
 * - unique()  : slug libre pour un modèle (suffixe -2, -3... en cas de collision).
 * - stable()  : conserve le slug déjà enregistré lors d'une modification (les URL publiques et les
 *               liens partagés ne changent plus quand on corrige un titre) ; n'en génère un
 *               que pour une création ou un slug vide.
 */
final class Slug
{
    /**
     * @param class-string<Model> $modelClass
     */
    public static function unique(string $modelClass, string $text, ?int $ignoreId = null, string $column = 'slug'): string
    {
        $base = Str::slug($text) ?: 'element';
        $slug = $base;
        $i = 2;

        while (
            $modelClass::query()
                ->where($column, $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * @param class-string<Model> $modelClass
     */
    public static function stable(string $modelClass, ?int $id, string $text, string $column = 'slug'): string
    {
        if ($id) {
            $current = $modelClass::query()->whereKey($id)->value($column);
            if (is_string($current) && $current !== '') {
                return $current;
            }
        }

        return self::unique($modelClass, $text, $id, $column);
    }
}
