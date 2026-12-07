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
