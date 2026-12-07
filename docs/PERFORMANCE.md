# Performance du front public

## Assets (sources et build)
- Sources : `public/assets/css/{fonts,libraries,style,icons,a11y}.css` et `public/assets/js/{jquery-3.7.1.min,plugins,main}.js`.
- Build : `npm install && npm run build` (`scripts/build-front-assets.mjs`) produit `public/assets/css/app.min.css` (concaténé, purgé avec PurgeCSS et minifié) et `public/assets/js/app.min.js` (minifié, chargé en `defer`).
- **À relancer après toute modification d'un fichier source**, puis déployer les deux fichiers `app.min.*` (l'URL porte `?v=filemtime`, le cache navigateur est donc invalidé automatiquement).
- Si une classe CSS est ajoutée dynamiquement (PHP/JS) sous une forme que PurgeCSS ne peut pas lire, l'ajouter à la liste blanche (`safelist`) du script.

## Polices et icônes
- Fira Sans (300/400/500/700) : WOFF2 auto-hébergés dans `public/assets/fonts/web/`, réduits au latin utile au français (~19 Ko chacun au lieu de ~24 Ko). **Roboto** : une seule police variable `Roboto-var.woff2` (axe de graisse 400 à 700, 25 Ko) à la place de deux fichiers identiques de 43 Ko. `font-display: swap`, préchargement de Fira Sans 500/700 et de Roboto. Plus d'appel à Google Fonts ni à Font Awesome (4 icônes remplacées par du CSS dans `a11y.css`).
- Police d'icônes `icomoon` en **deux parties complémentaires** (`icons.css`) : un noyau de 4 Ko (`icomoon-core.woff2`, les icônes réellement utilisées par le site) toujours chargé, et la police complète de 102 Ko (`icomoon.woff2`) qui ne se télécharge que si une page affiche une icône hors du noyau (par exemple une icône saisie en administration). Les deux règles `@font-face` ont la même famille et des `unicode-range` disjoints. Si une icône est ajoutée au CSS ou aux vues, elle fonctionne quand même (la police complète prend le relais) ; pour l'ajouter au noyau, régénérer `icomoon-core.woff2` avec `pyftsubset` à partir de `icomoon.woff2` et mettre à jour la plage dans `icons.css`.
- Logo de l'en-tête : `logo-180.webp` (12 Ko) à la place du PNG de 33 Ko ; un logo téléversé en administration est utilisé tel quel.

## Serveur
- `public/.htaccess` : compression (mod_deflate), en-têtes `Expires`/`Cache-Control` (images 30 jours, polices 1 an, CSS/JS 30 jours).
- Les doublons d'images ont été retirés de `public/` (`sliders/`, `projects/`, `settings/`, copies `.jpg`/`.jpeg` ayant un `.webp`) ; sauvegarde conservée hors du projet.

## CACHE_STORE / SESSION_DRIVER (décision à prendre par le propriétaire)
Le `.env` n'a **pas** été modifié. Aujourd'hui `CACHE_STORE`, `SESSION_DRIVER` et `QUEUE_CONNECTION` valent `database` : chaque requête ouvre des connexions MySQL supplémentaires, ce qui explique les erreurs `max_user_connections` sur l'hébergement mutualisé.
Recommandation :
1. `CACHE_STORE=file` (sans impact visible : le cache se reconstruit tout seul) ;
2. `SESSION_DRIVER=file` (**déconnecte tous les utilisateurs une fois** : à faire hors des heures d'usage de l'admin) ;
3. garder `QUEUE_CONNECTION=database` seulement si un worker/cron traite la file ; sinon `sync`.
Après modification : `php artisan config:clear`.

## Images (optimisation, dimensions, srcset)
- **À l'envoi** : toutes les images téléversées depuis l'admin passent par `App\Support\ImageOptimizer` (redimensionnement à une largeur maximale par type de contenu, jamais d'agrandissement, orientation EXIF corrigée, métadonnées supprimées, recompression). Le format et l'extension ne changent pas : les chemins enregistrés en base restent valides.
- **Variantes** : pour chaque image plus large que 420, 640 ou 860 px, jusqu'à trois copies WebP (`nom-420w.webp`, `nom-640w.webp`, `nom-860w.webp`) sont créées à côté de l'original ; une variante qui n'allège pas l'original d'au moins 10 % (image déjà très compressée) n'est pas conservée. Après un déploiement qui change ces largeurs, lancer `php artisan images:optimize` sur le serveur : tant que les nouvelles variantes n'existent pas, la page sert l'image d'origine, sans rien casser. Les vues les utilisent via `@srcset(...)` (le navigateur choisit la bonne taille) ; sans variante, l'image d'origine sert seule.
- **Dimensions** : `@imgsize(...)` renseigne `width` et `height` réels (mis en cache) pour que le navigateur réserve la place (pas de décalage de mise en page). Le CSS garde `height:auto` (`:where(img[height])`).
- **Images déjà en ligne** : lancer une fois sur le serveur `php artisan images:optimize --dry-run` (liste ce qui sera traité), puis `php artisan images:optimize`. La commande traite `storage/app/public` et la copie physique `public/storage`, sans renommer aucun fichier.
- Fonds de bannières : `.bg-img > img` est mis en page en CSS pur (`a11y.css`) ; l'image reste une vraie balise `<img>` avec `alt` et `title` (plus de conversion JavaScript en `background-image`). La première image du diaporama est préchargée (`fetchpriority="high"`), les suivantes sont en priorité basse.

## Cache de navigation (bouton Précédent)
Livewire envoie `Cache-Control: no-store` sur toute page contenant un composant. Le middleware `AllowBackForwardCache` rétablit le cache de navigation (bfcache) sur les pages publiques en lecture seule ; l'administration garde `no-store`.

## JavaScript (chargement à la demande)
Seuls jQuery et `main.js` (`app.min.js`, 96 Ko, 33 Ko compressé) sont chargés avec la page. Le reste arrive quand la page en a besoin :

| Bibliothèque | Fichier | Quand elle se charge |
|---|---|---|
| Bootstrap JS (Popper inclus) : menus mobiles, accordéons, onglets | `assets/js/vendor/bootstrap.min.js` | À l'inactivité du navigateur après le chargement, ou au premier clic sur un élément `data-bs-toggle` (le clic est mis en attente puis rejoué) |
| Slick (carrousels) | `assets/js/vendor/slick.min.js` | Carrousel visible à l'ouverture : à l'inactivité (la première diapositive est déjà affichée par le CSS) ; carrousel plus bas : à 600 px de l'écran |
| Magnific Popup (galerie) | `assets/js/vendor/magnific.min.js` | Pages avec galerie seulement : à l'inactivité ou au premier clic sur une image |
| Livewire + Alpine (~150 Ko) | route Livewire | Au premier geste (toucher, clic, clavier, focus), quand un formulaire approche de l'écran (400 px), ou pour rejouer un clic/envoi arrivé trop tôt. Téléchargement discret (prefetch) à l'inactivité. Voir `partials/front/livewire-lazy.blade.php` |
| Google Analytics | `googletagmanager.com` | Au premier geste ou 6 s après le chargement (la file `gtag()` est prête tout de suite) |

jQuery Nice Select est supprimé : aucun `<select>` public ne l'utilisait. Les sources des bibliothèques sont dans `assets/js/vendor-src/`, le build (`npm run build`) produit `app.min.js` et `vendor/*.min.js`. Ajouter un composant qui a besoin de Livewire dès l'ouverture de la page (par exemple `wire:init` ou `wire:poll`) demande de charger Livewire immédiatement dans le partial.

Historique : `plugins.js` ne contenait plus que 5 bibliothèques (bundle 356 Ko → 240 Ko). Il est maintenant découpé (ci-dessus).

## Mise en page : sections différées et polices
- `content-visibility: auto` (règle `main section + section, .footer` dans `a11y.css`) : le navigateur ne met en page ni ne dessine les sections sous la ligne de flottaison avant qu'elles approchent de l'écran. Mesuré sur l'accueil mobile : trois mises en page complètes de 199, 112 et 25 ms passent à 35, 31 et 26 ms, et le nombre d'objets mis en page au démarrage de 893 à environ 300. Les sections restent dans l'arbre d'accessibilité, la recherche de la page et les ancres ; `contain-intrinsic-size: auto 1100px` estime la hauteur avant affichage (un peu au-dessus de la réalité : la touche Fin atteint bien le vrai bas de page, vérifié sur mobile et bureau) puis mémorise la hauteur réelle. Le CLS mesuré en faisant défiler toute la page (5 pages, mobile) reste à 0, avec ou sans la règle.
- Polices préchargées : celles réellement affichées au premier rendu (Fira Sans 500 et 700, Roboto 400 et 700), pour éviter une seconde mise en page au remplacement de police. Fira Sans 400 (accueil seulement) n'est plus préchargée.
- Si un nouveau composant doit être mesuré dès l'ouverture (carrousel ou formulaire placé dans une section différée), observer la section qui le contient plutôt que l'élément lui-même : sa boîte existe toujours.

## Favicons
`public/favicon.ico` (16/32/48/64), `favicon-16x16.png`, `favicon-32x32.png`, `apple-touch-icon.png` (180), `icon-192.png`, `icon-512.png`, `site.webmanifest` et `theme-color` (#1a5d1a). Le partial `resources/views/partials/favicons.blade.php` est inclus par le site, l'administration et les pages d'erreur. Un favicon personnalisé enregistré dans les réglages remplace seulement l'icône 32×32, et uniquement si le fichier existe.
