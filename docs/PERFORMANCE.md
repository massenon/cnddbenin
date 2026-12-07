# Performance du front public

## Assets (sources et build)
- Sources : `public/assets/css/{fonts,libraries,style,icons,a11y}.css` et `public/assets/js/{jquery-3.7.1.min,plugins,main}.js`.
- Build : `npm install && npm run build` (`scripts/build-front-assets.mjs`) produit `public/assets/css/app.min.css` (concaténé, purgé avec PurgeCSS et minifié) et `public/assets/js/app.min.js` (minifié, chargé en `defer`).
- **À relancer après toute modification d'un fichier source**, puis déployer les deux fichiers `app.min.*` (l'URL porte `?v=filemtime`, le cache navigateur est donc invalidé automatiquement).
- Si une classe CSS est ajoutée dynamiquement (PHP/JS) sous une forme que PurgeCSS ne peut pas lire, l'ajouter à la liste blanche (`safelist`) du script.

## Polices et icônes
- Fira Sans (300/400/500/700) et Roboto : auto-hébergées dans `public/assets/fonts/web/` (WOFF2, `font-display: swap`, préchargement des fontes principales). Plus d'appel à Google Fonts ni à Font Awesome (4 icônes remplacées par du CSS dans `a11y.css`).
- Police d'icônes `icomoon` : WOFF2 (104 Ko au lieu de 864 Ko pour le SVG), `font-display: swap`.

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
- **Variantes** : pour chaque image plus large que 480 ou 800 px, deux copies WebP (`nom-480w.webp`, `nom-800w.webp`) sont créées à côté de l'original. Les vues les utilisent via `@srcset(...)` (le navigateur choisit la bonne taille) ; sans variante, l'image d'origine sert seule.
- **Dimensions** : `@imgsize(...)` renseigne `width` et `height` réels (mis en cache) pour que le navigateur réserve la place (pas de décalage de mise en page). Le CSS garde `height:auto` (`:where(img[height])`).
- **Images déjà en ligne** : lancer une fois sur le serveur `php artisan images:optimize --dry-run` (liste ce qui sera traité), puis `php artisan images:optimize`. La commande traite `storage/app/public` et la copie physique `public/storage`, sans renommer aucun fichier.
- Fonds de bannières : `.bg-img > img` est mis en page en CSS pur (`a11y.css`) ; l'image reste une vraie balise `<img>` avec `alt` et `title` (plus de conversion JavaScript en `background-image`). La première image du diaporama est préchargée (`fetchpriority="high"`), les suivantes sont en priorité basse.

## Cache de navigation (bouton Précédent)
Livewire envoie `Cache-Control: no-store` sur toute page contenant un composant. Le middleware `AllowBackForwardCache` rétablit le cache de navigation (bfcache) sur les pages publiques en lecture seule ; l'administration garde `no-store`.

## JavaScript
`plugins.js` ne contient plus que Popper, Bootstrap, Magnific Popup, Slick et jQuery Nice Select. Retirés car inutilisés : JQClass, Waypoints, CounterUp, jQuery Validation, MixItUp, jQuery UI, ImageZoomSL (bundle `app.min.js` : 356 Ko → 240 Ko).

## Favicons
`public/favicon.ico` (16/32/48/64), `favicon-16x16.png`, `favicon-32x32.png`, `apple-touch-icon.png` (180), `icon-192.png`, `icon-512.png`, `site.webmanifest` et `theme-color` (#1a5d1a). Le partial `resources/views/partials/favicons.blade.php` est inclus par le site, l'administration et les pages d'erreur. Un favicon personnalisé enregistré dans les réglages remplace seulement l'icône 32×32, et uniquement si le fichier existe.
