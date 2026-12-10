# Performance du front public

## Assets (sources et build)
- Sources : `public/assets/css/{fonts,libraries,style,icons,a11y}.css` et `public/assets/js/main.js` et `public/assets/js/vendor-src/`.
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
Seul `main.js` (`app.min.js`, **7 Ko**, JavaScript natif : menu mobile, sous-menus, barre collante, retour en haut, carrousels et galerie à déclencher) est chargé avec la page. **Plus aucun jQuery** (ni Slick ni Magnific Popup) : carrousels et visionneuse sont natifs. Le reste arrive quand la page en a besoin :

| Bibliothèque | Fichier | Quand elle se charge |
|---|---|---|
| Bootstrap JS (Popper inclus) : menus mobiles, accordéons, onglets | `assets/js/vendor/bootstrap.min.js` | À l'inactivité du navigateur après le chargement, ou au premier clic sur un élément `data-bs-toggle` (le clic est mis en attente puis rejoué) |
| Carrousels natifs (`vendor-src/carousel.js`, 8 Ko, même balisage et mêmes classes `.slick-*` que Slick : boucle infinie par clones, fondu pour le diaporama d'accueil, balayage tactile/souris, flèches du clavier, points, pause WCAG 2.2.2, aucun défilement automatique ni animation en mouvement réduit) | `assets/js/vendor/carousel.min.js` | Carrousel visible à l'ouverture : au premier geste ou 10 s après le chargement (la première diapositive est déjà affichée par le CSS) ; carrousel plus bas : à 600 px de l'écran |
| Visionneuse d'images native (`vendor-src/lightbox.js`, 4 Ko, classes `.mfp-*` conservées : Échap, flèches, focus piégé puis rendu, balayage) | `assets/js/vendor/lightbox.min.js` | Pages avec galerie seulement : au premier clic sur une image |
| Livewire + Alpine (~150 Ko) | route Livewire | Au premier geste (toucher, clic, clavier, focus), quand un formulaire approche de l'écran (400 px), ou pour rejouer un clic/envoi arrivé trop tôt. Téléchargement discret (prefetch) à l'inactivité. Voir `partials/front/livewire-lazy.blade.php` |
| Google Analytics | `googletagmanager.com` | Au premier geste ou 6 s après le chargement (la file `gtag()` est prête tout de suite) |

Jamais de jQuery : si un nouveau code a besoin d'une bibliothèque, l'ajouter comme `vendor-src/*.js` dans `scripts/build-front-assets.mjs`. Les règles du carrousel Bootstrap (`.carousel-item`, `.carousel-control-*`...) ne sont plus gardées dans les feuilles sur mesure (inutilisées, environ 3,7 Ko).

Historique : jQuery (88 Ko) + Slick (45 Ko) + Magnific Popup (21 Ko) = 154 Ko remplacés par 12 Ko natifs. Sans effet mesurable sur le score Lighthouse de l'accueil (ces scripts n'étaient déjà pas chargés pendant la mesure), mais moins de JavaScript à télécharger et à exécuter dès qu'un visiteur fait défiler la page.

jQuery Nice Select est supprimé : aucun `<select>` public ne l'utilisait. Les sources des bibliothèques sont dans `assets/js/vendor-src/`, le build (`npm run build`) produit `app.min.js` et `vendor/*.min.js`. Ajouter un composant qui a besoin de Livewire dès l'ouverture de la page (par exemple `wire:init` ou `wire:poll`) demande de charger Livewire immédiatement dans le partial.


Historique : `plugins.js` ne contenait plus que 5 bibliothèques (bundle 356 Ko → 240 Ko). Il est maintenant découpé (ci-dessus).

## Mise en page : sections différées et polices
- `content-visibility: auto` (règle `main section + section, .footer` dans `a11y.css`) : le navigateur ne met en page ni ne dessine les sections sous la ligne de flottaison avant qu'elles approchent de l'écran. Mesuré sur l'accueil mobile : trois mises en page complètes de 199, 112 et 25 ms passent à 35, 31 et 26 ms, et le nombre d'objets mis en page au démarrage de 893 à environ 300. Les sections restent dans l'arbre d'accessibilité, la recherche de la page et les ancres ; `contain-intrinsic-size: auto 1100px` estime la hauteur avant affichage (un peu au-dessus de la réalité : la touche Fin atteint bien le vrai bas de page, vérifié sur mobile et bureau) puis mémorise la hauteur réelle. Le CLS mesuré en faisant défiler toute la page (5 pages, mobile) reste à 0, avec ou sans la règle.
- Polices préchargées : celles réellement affichées au premier rendu (Fira Sans 500 et 700, Roboto 400 et 700), pour éviter une seconde mise en page au remplacement de police. Fira Sans 400 (accueil seulement) n'est plus préchargée.
- Si un nouveau composant doit être mesuré dès l'ouverture (carrousel ou formulaire placé dans une section différée), observer la section qui le contient plutôt que l'élément lui-même : sa boîte existe toujours.

## Favicons
`public/favicon.ico` (16/32/48/64), `favicon-16x16.png`, `favicon-32x32.png`, `apple-touch-icon.png` (180), `icon-192.png`, `icon-512.png`, `site.webmanifest` et `theme-color` (#1a5d1a). Le partial `resources/views/partials/favicons.blade.php` est inclus par le site, l'administration et les pages d'erreur. Un favicon personnalisé enregistré dans les réglages remplace seulement l'icône 32×32, et uniquement si le fichier existe.

## CSS sur mesure par page (feuille en ligne)
`app.min.css` (304 Ko, 47 Ko compressé) contient les règles de tout le site, alors qu'une page n'en utilise qu'environ 12 %. Le style et la mise en page de ces règles inutiles coûtaient 250 à 450 ms (mobile simulé). Chaque page publique a donc sa propre feuille, `public/assets/css/pages/<nom-de-route>.css` (par exemple `front.home.css`, `front.blog.show.css`), que `layouts/app.blade.php` insère en ligne dans le `<head>` : plus aucune feuille de style bloquante.

**Repli sur la feuille complète `app.min.css`** (lien `<link rel="stylesheet">` habituel) pour : les pages d'erreur et toute route sans fichier (par exemple la page d'une offre d'emploi tant qu'aucune offre n'existe pour la mesure), et toute page affichée avec d'anciennes saisies ou des erreurs de validation (`$errors`, `old()`), pour qu'aucun message ne s'affiche sans style.

**Ce que garde chaque feuille** (`scripts/build-critical-css.mjs`) :
- les règles dont au moins un élément existe dans la page, à 390, 768 et 1350 px, après avoir fait défiler toute la page (états `:hover`, `:focus` et pseudo-éléments compris) ;
- toutes les règles dont les classes figurent dans le gabarit Blade de la page, de la mise en page, des partiels et composants Livewire inclus et des vues de pagination : états vides, messages de succès ou d'erreur affichés par Livewire après un envoi, pagination ;
- les classes d'état posées par les scripts (menu mobile `menu-opened`, `actived`, `show`, barre collante, validation `is-invalid`...), même absentes de la page au moment de la mesure ;
- tout Slick (`.slick-*`, `carousel-*`) si la page contient un carrousel, et tout Magnific Popup (`.mfp-*`) si elle contient une galerie : ces composants s'initialisent après le chargement (scripts natifs à la demande), sans leurs règles la piste déborde et la page défile horizontalement ;
- toutes les règles de balises seules (`h1`, `ul`, `table`, `blockquote`...) : le contenu riche saisi en administration peut en utiliser que la page mesurée n'a pas ;
- les `@font-face`, `@keyframes` et `@property` utilisés par les règles gardées.

Les pages de détail (`front.blog.show`, `front.projects.show`, `front.domains.show`, `front.page.show`, `front.jobs.show`) réunissent les règles de trois pages réelles, trouvées par les liens de la page d'index.

**Régénérer** (obligatoire après `npm run build`, après toute modification d'un CSS source, d'un gabarit de page ou d'une classe posée par un script) :
```
npm i --no-save puppeteer-core            # une fois
# site local qui répond, base de données remplie, par exemple depuis le dossier public/ :
#   php -S 127.0.0.1:8140 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
node scripts/build-critical-css.mjs http://127.0.0.1:8140                  # toutes les pages
node scripts/build-critical-css.mjs http://127.0.0.1:8140 front.contact    # une ou plusieurs routes (séparées par des virgules)
```
Chrome est trouvé aux chemins usuels, sinon indiquer `CHROME_PATH`. Il faut des actualités, projets, domaines et pages statiques en base : sans eux la feuille de détail correspondante n'est pas générée (la page garde alors la feuille complète). Pour qu'une nouvelle page ait sa feuille, l'ajouter à `PAGES` en tête du script (route, chemin, gabarit). Les fichiers de `public/assets/css/pages/` sont versionnés ; aucune étape npm n'est nécessaire en production. Chaque fichier commence par l'empreinte de `app.min.css` (`/*h:…*/`) : le test `CriticalCssTest` échoue si `app.min.css` a changé sans régénération.

**Vérifier après régénération** : `document.documentElement.scrollWidth <= clientWidth` à 390, 768 et 1350 px, et comparer les captures (page entièrement défilée) feuille sur mesure contre `app.min.css`, pixel par pixel.

## Polices avec la feuille en ligne
Les polices préchargées par le layout (Fira Sans 500 et 700, Roboto variable) sont déclarées `font-display: optional` **dans les feuilles sur mesure** (le script remplace `swap` ; `app.min.css` reste inchangé). Elles sont demandées dès le premier octet, en même temps que la feuille en ligne. Si l'une manque la courte période d'attente (réseau très lent, première visite), la page garde la police de repli au lieu de se remettre en page au remplacement : une mise en page complète de moins (trace Chrome ralentie 4x sur la liste des actualités : environ -17 % de temps de mise en page, alors que `block` est pire que `swap`) et aucun saut visuel. Les polices sont ensuite en cache, donc les visites suivantes affichent Fira Sans et Roboto. Les graisses non préchargées (Fira Sans 300 et 400) et les icônes gardent `swap`. Si une police est ajoutée ou retirée des `<link rel="preload" as="font">` du layout, mettre à jour `PRELOADED_FONTS` dans `scripts/build-critical-css.mjs` et régénérer.

## HTML allégé (DOM et poids)
- Middleware `CompactHtml` (pages publiques, GET) : les retours à la ligne et l'indentation entre deux balises deviennent un seul espace (environ -10 % de HTML : accueil 200 Ko -> 179 Ko). Rendu identique ; `<script>`, `<style>`, `<pre>`, `<textarea>`, commentaires et attributs ne sont pas touchés. L'administration et Livewire (`/livewire/*`) sont exclus.
- Commentaires HTML retirés des vues publiques (ils étaient envoyés au navigateur) ; utiliser `{{-- --}}`.
- Enveloppes inutiles retirées : `row > col-12 text-center` des titres de page (remplacé par un seul `div.text-center`), enveloppes `row/col-12/d-flex` de la barre du haut, `span.social-text` vide. Les autres fusions testées sont **à ne pas refaire** : fusionner `.footer-widget-*` avec la colonne (`.footer [class*=footer-widget]` ajoute 30 px de marge) ou retirer `row > col-12` autour d'un carrousel Slick (+40 px de hauteur) change la mise en page.
- Le DOM est déjà proche du minimum : le menu mobile est exclu du rendu (`content-visibility`), les sections sous la ligne de flottaison sont différées, et ce qui est masqué en CSS (barre du haut sous 1200 px, diapositives de carrousel non initialisées) est du contenu réel.

## Allègement des feuilles sur mesure (propriétés personnalisées)
`dropUnreadCustomProperties` (`scripts/build-critical-css.mjs`) retire de chaque feuille les propriétés personnalisées (`--bs-*`...) qu'aucun `var()` ne lit (ni dans les feuilles, ni dans les vues, composants PHP ou scripts du front) : le thème Bootstrap en déclare plus de 300 sur `:root`, la plupart inutiles. Si une classe ou un contenu saisi en administration utilise `var(--bs-...)` dans un attribut `style`, la propriété est conservée tant que la vue la cite ; pour un contenu venant de la base, citer la propriété dans une vue ou retirer l'étape.
