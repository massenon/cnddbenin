<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Jeton de désinscription de la newsletter : renseigné pour tous les abonnés et unique.
 * Idempotente : sans effet si le jeton est déjà rempli et indexé.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('newsletters') || ! Schema::hasColumn('newsletters', 'token')) {
            return;
        }

        // 1. Abonnés sans jeton (ou doublons de jeton) : un nouveau jeton aléatoire.
        $seen = [];
        DB::table('newsletters')->orderBy('id')->get(['id', 'token'])->each(function ($row) use (&$seen) {
            if (empty($row->token) || isset($seen[$row->token])) {
                do {
                    $token = Str::random(40);
                } while (isset($seen[$token]) || DB::table('newsletters')->where('token', $token)->exists());

                DB::table('newsletters')->where('id', $row->id)->update(['token' => $token]);
                $seen[$token] = true;
            } else {
                $seen[$row->token] = true;
            }
        });

        // 2. Index unique (s'il n'existe pas déjà).
        $hasUnique = collect(Schema::getIndexes('newsletters'))
            ->contains(fn ($index) => $index['unique'] && $index['columns'] === ['token']);

        if (! $hasUnique) {
            Schema::table('newsletters', function (Blueprint $table) {
                $table->unique('token', 'newsletters_token_unique');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('newsletters')) {
            return;
        }

        $hasIndex = collect(Schema::getIndexes('newsletters'))->contains(fn ($index) => $index['name'] === 'newsletters_token_unique');

        if ($hasIndex) {
            Schema::table('newsletters', function (Blueprint $table) {
                $table->dropUnique('newsletters_token_unique');
            });
        }
    }
};
