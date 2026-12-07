<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\ImageOptimizer;
use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

/**
 * Recompresse les images déjà téléversées (partenaires, projets, articles, événements, bannières…).
 * Les noms de fichiers ne changent pas : aucune mise à jour de la base n'est nécessaire.
 * À lancer une fois après le déploiement ; --dry-run affiche seulement le gain estimé.
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Ne modifie rien, affiche seulement les fichiers concernés}';

    protected $description = 'Redimensionne et recompresse les images téléversées du disque public';

    /** Largeur maximale par dossier (px) ; le reste utilise 1600. */
    private const MAX_WIDTH = [
        'partners' => 600, 'testimonials' => 500, 'employees' => 700, 'settings' => 800, 'domains' => 1200,
        'blog' => 1400, 'events' => 1400, 'projects/thumbs' => 1000, 'sliders' => 1920, 'pages' => 1920,
    ];

    public function handle(ImageOptimizer $optimizer): int
    {
        // Deux emplacements possibles : le disque public (storage/app/public) et, sur un hébergement sans lien
        // symbolique, la copie physique public/storage. Les deux sont traités (sans doublon si c'est un lien).
        $roots = array_values(array_unique(array_filter([
            realpath(storage_path('app/public')),
            realpath(public_path('storage')),
        ])));
        $total = 0;
        $count = 0;

        foreach ($roots as $root) {
            // Anciennes variantes 480/800 px, remplacées par 420/640/860 px : devenues inutiles, on les supprime.
            $legacy = 0;
            foreach ((new Finder())->files()->in($root)->name('/-(480|800)w\.webp$/') as $old) {
                if (! $this->option('dry-run')) {
                    @unlink($old->getRealPath());
                }
                $legacy++;
            }
            if ($legacy > 0) {
                $this->line(sprintf('%d ancienne(s) variante(s) 480/800 px %s.', $legacy, $this->option('dry-run') ? 'à supprimer' : 'supprimée(s)'));
            }

            $files = (new Finder())->files()->in($root)->name('/\.(jpe?g|png|webp)$/i')->notPath('livewire-tmp')->notName('/-\d+w\.webp$/');
            foreach ($files as $fileInfo) {
                $relative = str_replace('\\', '/', $fileInfo->getRelativePathname());
                $max = 1600;
                foreach (self::MAX_WIDTH as $folder => $width) {
                    if (str_starts_with($relative, $folder . '/')) {
                        $max = $width;
                        break;
                    }
                }
                $absolute = $fileInfo->getRealPath();
                if ($this->option('dry-run')) {
                    $info = @getimagesize($absolute);
                    if ($info && ($info[0] > $max || filesize($absolute) > 250_000)) {
                        $this->line(sprintf('%s  %dx%d  %d Ko  (max %d px)', $relative, $info[0], $info[1], filesize($absolute) / 1024, $max));
                        $count++;
                    }

                    continue;
                }
                $gain = $optimizer->optimize($absolute, $max);
                $optimizer->variants($absolute);
                if ($gain > 0) {
                    $total += $gain;
                    $count++;
                    $this->line(sprintf('%s : -%d Ko', $relative, $gain / 1024));
                }
            }
        }

        $this->info($this->option('dry-run')
            ? "{$count} image(s) à optimiser."
            : sprintf('%d image(s) optimisée(s), %.1f Mo gagnés.', $count, $total / 1048576));

        return self::SUCCESS;
    }
}
