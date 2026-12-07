<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Ajoute un slug lisible (SEO) aux projets et aux offres d'emploi.
 *
 * - Migration additive et idempotente (hasColumn) : les anciennes URL /projet/{project_number|id}
 *   et /recrutement/offre/{id} continuent de fonctionner (redirection 301 vers le slug).
 * - Les lignes existantes sont renseignées (backfill) à partir du titre, avec suffixe -2, -3...
 *   en cas de doublon, AVANT la pose de l'index unique.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->addSlug('projects');
        $this->addSlug('job_posts');
    }

    public function down(): void
    {
        foreach (['projects', 'job_posts'] as $table) {
            if (Schema::hasColumn($table, 'slug')) {
                Schema::table($table, function (Blueprint $t) use ($table) {
                    $t->dropUnique($table . '_slug_unique');
                    $t->dropColumn('slug');
                });
            }
        }
    }

    private function addSlug(string $table): void
    {
        if (! Schema::hasColumn($table, 'slug')) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('slug')->nullable()->after('title');
            });
        }

        // Backfill : uniquement les lignes sans slug.
        $used = DB::table($table)->whereNotNull('slug')->pluck('slug')->flip()->all();

        DB::table($table)->whereNull('slug')->orderBy('id')->select(['id', 'title'])->each(function ($row) use ($table, &$used) {
            $base = Str::slug((string) $row->title) ?: ($table === 'projects' ? 'projet' : 'offre');
            $slug = $base;
            $i = 2;
            while (isset($used[$slug])) {
                $slug = $base . '-' . $i++;
            }
            $used[$slug] = true;

            DB::table($table)->where('id', $row->id)->update(['slug' => $slug]);
        });

        // Index unique (si absent).
        $indexName = $table . '_slug_unique';
        // Portable (MySQL, SQLite des tests) : on interroge l'API de schéma plutôt que SHOW INDEX.
        $exists = collect(Schema::getIndexes($table))->contains(fn ($index) => $index['name'] === $indexName);
        if (! $exists) {
            Schema::table($table, function (Blueprint $t) {
                $t->unique('slug');
            });
        }
    }
};
