<p align="center"><img src="docs/social-preview.png" alt="CNDD Bénin : site web et espace d'administration de l'ONG Communautés Nature et Développement Durable" width="100%"></p>

# CNDD Bénin

**Site web et espace d'administration d'une ONG environnementale.** Vitrine publique (projets, actualités, événements,
galerie, dons, volontariat, recrutement) et outil de gestion interne (RH, volontariat, communication, dons), construits
avec Laravel 13 et Livewire 4, **entièrement en français**, pour un hébergement mutualisé cPanel.

Domaine : **cndd-benin.org** · Cotonou, Bénin · Projet de l'ONG Communautés Nature et Développement Durable.

---

## Le projet

CNDD Bénin protège la nature et améliore les conditions de vie des communautés rurales : agriculture durable, changement
climatique, forêts et environnement, réduction de la pauvreté, sécurité alimentaire, inclusion sociale et innovation
numérique. Ce projet donne à l'ONG un site qui présente ses actions et recueille dons, candidatures et messages, et un
back-office qui évite les cahiers et les tableurs.

Cette version est le fruit d'un **audit complet** du site existant : référencement, accessibilité, performance, sécurité
et ergonomie de l'administration. Le contenu et la base de données d'origine sont conservés.

- **Pages publiques en français**, adresses lisibles (slugs stables, redirections 301 depuis les anciennes adresses).
- **Accessibilité WCAG 2.2 AA** : aucune violation relevée par l'outil axe-core sur les pages testées.
- **61 tests automatisés** et 57 migrations, rejouables sur une base vierge.

## Fonctionnalités

### Site public
| | |
|---|---|
| **Accueil et présentation** | Carrousel d'actions, mission, vision et valeurs, objectifs spécifiques, équipe dirigeante, partenaires |
| **Domaines d'intervention** | Une page par domaine, avec ses projets et ses axes stratégiques |
| **Projets et actualités** | Projets de terrain, blog avec recherche et filtre par catégorie, événements, galerie paginée |
| **Participer** | Dons, volontariat, offres de recrutement avec candidature en ligne, newsletter |
| **Contact et aide** | Formulaire de contact, questions fréquentes, avis des communautés, plan du site |
| **Protection contre le spam** | Champ piège invisible et limite d'envois sur chaque formulaire public |
| **SEO** | Titres et descriptions par page, Open Graph, Twitter Card, données structurées JSON-LD, fil d'Ariane, plan du site, `robots.txt` |
| **Accessibilité** | Lien d'accès au contenu, navigation au clavier, menu mobile accessible, contrastes AA, mouvement réduit respecté |
| **Responsive** | Ordinateur, portable, tablette et mobile, de 320 à 1536 px sans défilement horizontal |
| **Performance** | CSS et JS regroupés et minifiés, polices auto-hébergées, images différées, en-têtes de cache |

### Administration
| | |
|---|---|
| **Tableau de bord** | Indicateurs clés et graphiques, alertes, raccourcis, recherche globale |
| **Contenu du site** | Pages, actualités et catégories, projets, domaines d'intervention, événements, galerie, diaporama, partenaires, avis, objectifs, FAQ |
| **Communication** | Annonces, newsletter et abonnés, messages de contact, commentaires à modérer |
| **Ressources humaines** | Personnel, départements, fonctions, contrats, congés, démissions, évaluations, ordres de mission |
| **Recrutement** | Offres d'emploi, candidatures, entretiens |
| **Volontariat** | Bénévoles, formations, missions, ateliers, réunions et salles |
| **Dons** | Suivi des dons reçus et des références |
| **Système** | Utilisateurs et rôles, paramètres du site, journal d'audit, profil |
| **Ergonomie** | Tableaux Livewire avec tri et recherche, fenêtres de création et de suppression, notifications SweetAlert2, éditeur de texte riche |

### Sécurité
- **Rôles** administrateur, responsable, équipe et chef de volontaires, avec un menu qui n'affiche que les modules autorisés.
- **Journal d'audit** des créations, modifications, suppressions et connexions.
- **Session verrouillée** après inactivité, avec limitation des tentatives de déverrouillage.
- **Fichiers sensibles** (CV, contrats, pièces d'identité) servis uniquement à un utilisateur connecté et autorisé.
- **Contenu HTML nettoyé** avant affichage, en-têtes de sécurité, cookies chiffrés, aucun secret dans le dépôt.

## Technologies

| Couche | Choix |
|---|---|
| Back-end | **Laravel 13**, PHP 8.3, MySQL |
| Interface | **Livewire 4** (pages complètes), jQuery et Slick pour le site public |
| Site public | Blade, Bootstrap 5.3, polices Fira Sans et Roboto auto-hébergées |
| Administration | Thème GXON, SweetAlert2, Quill, ApexCharts |
| Qualité | PHPUnit, axe-core, Lighthouse |
| Hébergement | cPanel mutualisé (Apache), sans processus de fond ni Node sur le serveur |

## Documentation

- [Guide d'administration](docs/ADMIN.md) · [Mise en production](docs/DEPLOIEMENT.md) · [Performance](docs/PERFORMANCE.md)
- Un modèle de configuration de production est fourni dans `.env.production.example`.

---

<sub>Projet CNDD Bénin · Cotonou, Bénin · Fondé sur Laravel 13 et Livewire 4</sub>
