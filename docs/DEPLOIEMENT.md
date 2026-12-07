# Mise en production (cPanel)

Tout a été testé sur une **copie locale** de la base. La production n'a jamais été touchée : suivez cette procédure dans l'ordre.

## 0. Avant de commencer
1. **Sauvegarder la base** (cPanel › phpMyAdmin › Exporter, ou `mysqldump`) **et** le dossier `storage/app/public` + `public/storage`.
2. Prévoir 15 minutes hors des heures d'utilisation de l'admin.

## 1. Envoyer le code
- Remplacer le contenu du projet **sauf** `.env`, `storage/` et `public/storage/` (uploads et configuration du serveur).
- Ne pas envoyer : `node_modules/`, `tests/`, `*.sql`, `*.zip`, `error_log`, `storage/logs/*.log`.
- Dépendances : `composer install --no-dev --optimize-autoloader` (sur le serveur) ou envoi du dossier `vendor/` installé avec `--no-dev`.

## 2. Migrations (dans cet ordre, toutes idempotentes)
```bash
php artisan migrate --force
```
Migrations ajoutées par cette version :
1. `2026_04_08_222433_create_faqs_table` (FAQ)
2. `2026_12_06_100000_create_contact_messages_table` (messages du formulaire de contact)
3. `2026_12_06_110000_add_slug_to_projects_and_job_posts` (URLs lisibles)
4. `2026_12_06_120000_harden_newsletters_token` (jeton de désinscription par abonné)
5. `2026_12_06_120100_add_donor_phone_to_donations_table`
6. `2026_12_06_130000_add_ip_address_to_audit_logs_table` (journal d'audit)

Puis, une seule fois : `php artisan db:seed --class=FaqSeeder`.

## 3. Caches
```bash
php artisan config:clear && php artisan route:clear && php artisan view:clear
```
**Ne pas lancer `route:cache`** (closures dans `routes/web.php`).

## 4. Fichiers sensibles (CV, contrats, pièces d'identité…)
Ces fichiers ne doivent plus être dans `public/storage` :
```bash
php artisan files:privatize           # simulation : liste ce qui serait déplacé
php artisan files:privatize --force    # déplace vers storage/app/private (les chemins en base restent identiques)
```
Vérifier ensuite qu'un CV s'ouvre depuis l'admin (Recrutement › Candidats) et qu'une ancienne URL `/storage/cvs/...` répond 404.

## 5. Réglages à décider
- `ADMIN_LOCK_AFTER_MINUTES` (30 par défaut, 0 = pas de verrouillage automatique).
- `CACHE_STORE` / `SESSION_DRIVER` : voir `PERFORMANCE.md` (passer à `file` réduit les erreurs `max_user_connections`, mais **déconnecte tout le monde une fois**).
- Compte administrateur : créer/contrôler les comptes dans **Système › Utilisateurs & rôles** (rôles `admin`, `manager`, `staff`, `volunteer_lead`).

## 6. Vérifications après mise en ligne
- `https://cndd-benin.org/`, `/robots.txt`, `/sitemap.xml` répondent ; `www.` redirige vers le domaine sans `www`.
- `/admin` redirige vers la connexion ; connexion, déconnexion, écran « Verrouiller ».
- Un utilisateur `staff` ne voit ni Personnel, ni Dons, ni Paramètres, et reçoit 403 en tapant l'URL.
- Images `/storage/...` affichées (la route `/storage/{chemin}` suppose qu'Apache laisse passer à `index.php` les fichiers absents de `public/storage`).
- Règles `.htaccess` actives (compression, en-têtes de cache) : onglet Réseau du navigateur, ou `curl -I -H "Accept-Encoding: gzip" https://cndd-benin.org/assets/css/app.min.css`.
- Envoi réel d'un e-mail (formulaire de contact, mot de passe oublié) : les tests locaux utilisaient le mailer `log`.
- Soumettre le sitemap dans Google Search Console.

## 7. Retour arrière
Restaurer la sauvegarde de la base et remettre l'ancien code. Les migrations ont des `down()` ; les fichiers déplacés par `files:privatize` restent dans `storage/app/private`.
