<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\PrivateFileStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Déplace les anciens fichiers sensibles du disque public (accessibles par URL) vers le disque privé.
 *
 * Les chemins relatifs enregistrés en base restent identiques : seul le disque change,
 * et PrivateFileController sait lire les deux disques. Aucune mise à jour de la base n'est donc nécessaire.
 *
 * Par défaut : simulation (dry-run). Passer --force pour exécuter réellement.
 *   php artisan files:privatize           # simulation
 *   php artisan files:privatize --force   # déplacement réel
 */
class PrivatizeFiles extends Command
{
    protected $signature = 'files:privatize {--force : Déplace réellement les fichiers (sinon simulation)}';

    protected $description = 'Déplace les fichiers sensibles (CV, pièces, contrats, démissions, missions) du disque public vers le disque privé';

    /** table => [colonnes de chemins] ; condition optionnelle pour documents. */
    private const TARGETS = [
        ['candidates', ['cv_path', 'motivation_letter_path', 'id_card_path'], null],
        ['employee_contracts', ['file_path'], null],
        ['resignations', ['document'], null],
        ['mission_orders', ['report_path'], null],
        ['mission_reports', ['file_path'], null],
        // Les documents publics (rapports, documents légaux) restent publics.
        ['documents', ['file_path'], ['is_public', 0]],
    ];

    public function handle(): int
    {
        $force = (bool) $this->option('force');
        $this->info($force ? 'MODE RÉEL : les fichiers seront déplacés.' : 'SIMULATION (dry-run) : aucun fichier ne sera modifié. Ajoutez --force pour exécuter.');

        $moved = $missing = $already = $stale = 0;

        foreach (self::TARGETS as [$table, $columns, $condition]) {
            foreach ($columns as $column) {
                $query = DB::table($table)->whereNotNull($column)->where($column, '!=', '');
                if ($condition) {
                    $query->where($condition[0], $condition[1]);
                }

                foreach ($query->pluck($column) as $path) {
                    if (!PrivateFileStorage::isSafePath($path)) {
                        $this->warn("[ignoré] chemin invalide : {$table}.{$column} = {$path}");
                        continue;
                    }

                    if (Storage::disk('local')->exists($path)) {
                        $already++;
                        // Une copie publique peut subsister (ancien déplacement partiel) : on la retire aussi.
                        $stale += $this->purgePublicCopies($path, $force);
                        continue;
                    }

                    if (!Storage::disk('public')->exists($path)) {
                        $this->warn("[absent]  {$table}.{$column} : {$path}");
                        $missing++;
                        continue;
                    }

                    $this->line(($force ? '[déplacé] ' : '[à déplacer] ') . "{$table}.{$column} : {$path}");

                    if ($force) {
                        Storage::disk('local')->put($path, Storage::disk('public')->get($path));
                        if (Storage::disk('local')->exists($path)) {
                            Storage::disk('public')->delete($path);
                            $stale += $this->purgePublicCopies($path, true);
                        }
                    }
                    $moved++;
                }
            }
        }

        $this->info("Terminé : {$moved} " . ($force ? 'déplacé(s)' : 'à déplacer') . ", {$already} déjà privé(s), {$missing} introuvable(s), {$stale} copie(s) publique(s) " . ($force ? 'supprimée(s)' : 'à supprimer') . '.');

        return self::SUCCESS;
    }

    /**
     * Supprime les copies restées accessibles par URL : sur le disque public et dans public/storage
     * (sur un hébergement sans lien symbolique, public/storage est un vrai dossier, copie du disque public).
     * Retourne le nombre de copies trouvées.
     */
    private function purgePublicCopies(string $path, bool $force): int
    {
        $found = 0;

        $copies = [public_path('storage/' . $path)];
        if (Storage::disk('public')->exists($path)) {
            $copies[] = Storage::disk('public')->path($path);
        }

        foreach (array_unique($copies) as $copy) {
            if (is_file($copy) && !is_link($copy)) {
                $found++;
                if ($force) {
                    @unlink($copy);
                }
            }
        }

        return $found;
    }
}
