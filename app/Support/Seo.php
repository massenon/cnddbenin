<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Métadonnées SEO d'une page publique (title, description, canonical, Open Graph, Twitter, JSON-LD).
 *
 * Pourquoi cette classe : avec Livewire en pages complètes, le composant est rendu dans {{ $slot }}
 * AVANT le layout. Les @yield('title') / @yield('meta_description') du layout restaient donc vides.
 * Ici, chaque composant (ou vue) peut appeler `app(Seo::class)->set([...])` pendant son rendu ;
 * le layout lit ensuite le résultat via `resolve()` (voir partials/front/seo.blade.php).
 *
 * Sans appel explicite, le titre et la description viennent de la table PAGES ci-dessous
 * (clé = nom de la route), donc chaque page publique a des métadonnées uniques.
 *
 * Clés acceptées par set() :
 *   title        Titre de la page, SANS le nom du site (ajouté automatiquement).
 *   title_full   Titre complet de l'onglet, sans suffixe (ex. accueil).
 *   description  Meta description (nettoyée et tronquée à ~155 caractères).
 *   image        Chemin relatif au disque public (ex. « blog/xx.jpg ») ou URL absolue.
 *   type         website (défaut) ou article.
 *   published_time, modified_time   Pour type = article (date ou chaîne ISO).
 *   noindex      true pour demander noindex,follow.
 *   breadcrumb   Fil d'Ariane explicite : [['name' => '...', 'url' => '...'], ...] (sinon automatique).
 */
final class Seo
{
    /**
     * Métadonnées par route. 'crumb' = libellé court du fil d'Ariane ; 'parent' = route parente.
     * Les textes décrivent uniquement ce que le site propose réellement (aucun chiffre ni fait inventé).
     */
    public const PAGES = [
        'front.home' => [
            'title_full' => 'CNDD Bénin – Protéger la nature, améliorer la vie',
            'description' => "Communautés Nature et Développement Durable (CNDD) agit au Bénin pour protéger l'environnement et améliorer les conditions de vie des communautés locales.",
            'crumb' => 'Accueil',
        ],
        'front.about' => [
            'title' => 'Qui sommes-nous ? Vision, mission et valeurs',
            'description' => "Découvrez l'ONG CNDD : sa vision, sa mission, ses valeurs et son engagement pour la protection de la nature et le développement durable au Bénin.",
            'crumb' => 'Qui sommes-nous ?',
        ],
        'front.team' => [
            'title' => 'Notre équipe dirigeante',
            'description' => "Rencontrez l'équipe de CNDD Bénin : les responsables et collaborateurs qui pilotent les actions de l'ONG pour la nature et le développement durable.",
            'crumb' => 'Équipe',
        ],
        'front.objectives' => [
            'title' => 'Nos objectifs spécifiques',
            'description' => "Les objectifs spécifiques de l'ONG CNDD pour protéger l'environnement, soutenir les communautés et promouvoir un développement durable au Bénin.",
            'crumb' => 'Objectifs',
        ],
        'front.domains.index' => [
            'title' => "Nos domaines d'intervention",
            'description' => "Explorez les domaines d'intervention de CNDD au Bénin : conservation de la nature, développement durable et actions concrètes auprès des communautés.",
            'crumb' => 'Domaines',
            'collection' => true,
        ],
        'front.domains.show' => ['parent' => 'front.domains.index'],
        'front.projects.index' => [
            'title' => 'Nos projets sur le terrain',
            'description' => "Découvrez les projets menés par CNDD au Bénin : objectifs, zones d'intervention, partenaires et réalisations pour la nature et les communautés.",
            'crumb' => 'Projets',
            'collection' => true,
        ],
        'front.projects.show' => ['parent' => 'front.projects.index'],
        'front.blog.index' => [
            'title' => 'Actualités et médias',
            'description' => "Suivez l'actualité de CNDD Bénin : articles, reportages et nouvelles de nos actions pour la protection de la nature et des communautés.",
            'crumb' => 'Actualités',
            'collection' => true,
        ],
        'front.blog.show' => ['parent' => 'front.blog.index'],
        'front.gallery' => [
            'title' => 'Médiathèque photos',
            'description' => "Parcourez la médiathèque de CNDD : photos de nos actions de terrain, ateliers et événements pour l'environnement et les communautés au Bénin.",
            'crumb' => 'Médiathèque',
            'collection' => true,
        ],
        'front.testimonials' => [
            'title' => 'Avis des communautés',
            'description' => "Ce que disent les communautés et les partenaires de l'impact des actions de l'ONG CNDD pour la nature et le développement durable au Bénin.",
            'crumb' => 'Avis des communautés',
        ],
        'front.contact' => [
            'title' => 'Contactez-nous',
            'description' => "Contactez l'ONG CNDD Bénin pour une question, un partenariat ou une proposition de collaboration : écrivez-nous via le formulaire ou par téléphone.",
            'crumb' => 'Contact',
        ],
        'front.donations' => [
            'title' => 'Faire un don',
            'description' => "Soutenez l'ONG CNDD en faisant un don : votre contribution aide à financer des actions de protection de la nature et d'amélioration de la vie des communautés.",
            'crumb' => 'Faire un don',
        ],
        'front.events.index' => [
            'title' => 'Événements et webinaires',
            'description' => "Retrouvez les conférences, webinaires et commémorations organisés par CNDD Bénin pour sensibiliser et mobiliser autour de la protection de la nature.",
            'crumb' => 'Événements',
            'collection' => true,
        ],
        'front.reports' => [
            'title' => "Rapports d'activités et transparence",
            'description' => "Consultez les rapports d'activités, rapports financiers et documents stratégiques publics de l'ONG CNDD, dans une démarche de transparence.",
            'crumb' => "Rapports d'activités",
            'collection' => true,
        ],
        'front.legal' => [
            'title' => 'Documents légaux et institutionnels',
            'description' => "Accédez aux documents légaux et institutionnels de l'ONG CNDD : statuts, règlements et autres documents officiels mis à la disposition du public.",
            'crumb' => 'Documents légaux',
            'collection' => true,
        ],
        'front.partners' => [
            'title' => 'Nos partenaires et bailleurs',
            'description' => "Découvrez les partenaires techniques et financiers qui accompagnent l'ONG CNDD dans ses actions pour la nature et le développement durable au Bénin.",
            'crumb' => 'Partenaires',
        ],
        'front.jobs.index' => [
            'title' => 'Recrutement et carrières',
            'description' => "Consultez les offres d'emploi et de stage ouvertes à CNDD Bénin et rejoignez une équipe engagée pour la nature et le développement durable.",
            'crumb' => 'Recrutement',
            'collection' => true,
        ],
        'front.jobs.show' => ['parent' => 'front.jobs.index'],
        'front.faq' => [
            'title' => 'Questions fréquentes (FAQ)',
            'description' => "Retrouvez les réponses aux questions fréquentes sur l'ONG CNDD : ses actions, la manière de la soutenir, de s'engager auprès d'elle ou de la contacter.",
            'crumb' => 'FAQ',
        ],
        'front.page.show' => [],
        'front.sitemap' => [
            'title' => 'Plan du site',
            'description' => "Plan du site de CNDD Bénin : accédez rapidement à toutes les pages, domaines d'intervention, projets, actualités et ressources de l'ONG.",
            'crumb' => 'Plan du site',
        ],
    ];

    /** @var array<string, mixed> */
    private array $data = [];

    /** @var list<array<string, mixed>> */
    private array $schemas = [];

    /**
     * Définit (ou complète) les métadonnées de la page courante.
     *
     * @param array<string, mixed> $data
     */
    public function set(array $data): static
    {
        $this->data = array_merge($this->data, array_filter($data, fn ($v) => $v !== null && $v !== ''));

        return $this;
    }

    /**
     * Ajoute un bloc JSON-LD (tableau PHP avec @type). '@context' est ajouté automatiquement.
     *
     * @param array<string, mixed> $schema
     */
    public function schema(array $schema): static
    {
        $this->schemas[] = $schema;

        return $this;
    }

    /**
     * Calcul final, appelé une seule fois par le layout.
     *
     * @return array<string, mixed>
     */
    public function resolve(?string $livewireTitle = null): array
    {
        $settings = SiteSettings::all();
        $siteName = (string) ($settings['website_name'] ?? 'CNDD ONG');
        $baseUrl = rtrim((string) config('app.url'), '/');

        $request = request();
        $routeName = $request->route()?->getName();
        $page = self::PAGES[$routeName] ?? [];

        // --- Titre -------------------------------------------------------------------------------
        $pageNumber = max(1, (int) $request->query('page', 1));
        $title = $this->data['title'] ?? ($page['title'] ?? null);
        if ($title === null && $livewireTitle) {
            // Filet de sécurité : on retire un éventuel suffixe « - CNDD » / « - CNDD ONG » déjà présent.
            $title = trim((string) preg_replace('/\s*[-|–]\s*CNDD( ONG)?\s*$/u', '', $livewireTitle));
        }

        $full = $this->data['title_full'] ?? ($page['title_full'] ?? null);
        if ($full === null) {
            $title = $title ?: $siteName;
            $suffix = $pageNumber > 1 ? ' – Page ' . $pageNumber : '';
            // Suffixe court (« CNDD Bénin ») pour garder des titres lisibles (< 60 caractères) :
            // le nom complet de l'ONG reste utilisé dans og:site_name et le JSON-LD.
            $brand = preg_match('/\(([^)]{2,12})\)/u', $siteName, $m) ? trim($m[1]) . ' Bénin' : $siteName;
            $shortTitle = $title . $suffix;
            // Balise <title> limitée à 60 caractères (affichage complet dans les résultats Google) :
            // le titre long reste entier dans le <h1>, og:title et le JSON-LD.
            $room = max(20, 60 - mb_strlen($suffix . ' | ' . $brand));
            $titleTag = $title === $siteName ? $title : Str::limit($title, $room, '…', true);
            $full = $title === $siteName ? $title . $suffix : $titleTag . $suffix . ' | ' . $brand;
        } else {
            $shortTitle = $full;
        }

        // --- Description -------------------------------------------------------------------------
        $description = $this->data['description'] ?? ($page['description'] ?? null);
        if (! $description) {
            $description = (string) ($settings['mission'] ?? "ONG CNDD – Protéger la nature, améliorer la vie au Bénin.");
        }
        $description = self::excerpt((string) $description, 155);
        if ($pageNumber > 1) {
            $description = self::excerpt($description, 140) . ' (page ' . $pageNumber . ')';
        }

        // --- URL canonique : APP_URL + chemin, sans paramètres sauf ?page=N (N > 1) -----------------
        $path = strtok((string) $request->getRequestUri(), '?') ?: '/';
        $canonical = $baseUrl . $path;
        if ($pageNumber > 1) {
            $canonical .= '?page=' . $pageNumber;
        }

        // --- Robots ------------------------------------------------------------------------------
        $noindex = ! empty($this->data['noindex']) || $request->filled('search');
        $robots = $noindex ? 'noindex,follow' : 'index,follow,max-image-preview:large';

        // --- Images ------------------------------------------------------------------------------
        $image = $this->absoluteImage($this->data['image'] ?? null);

        $type = $this->data['type'] ?? 'website';

        $organization = $this->organization($settings, $siteName, $baseUrl);

        return [
            'siteName' => $siteName,
            'title' => $full,
            'shortTitle' => $shortTitle,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'image' => $image,
            'type' => $type,
            'locale' => 'fr_FR',
            'published_time' => $this->isoDate($this->data['published_time'] ?? null),
            'modified_time' => $this->isoDate($this->data['modified_time'] ?? null),
            'jsonld' => $this->buildJsonLd($organization, $siteName, $baseUrl, $canonical, $routeName, $page, $shortTitle, $description, $pageNumber),
        ];
    }

    /**
     * Organisation en ligne (nom + url), pour author / publisher / organizer : les blocs JSON-LD
     * étant dans des balises <script> séparées, on évite de dépendre d'une référence @id.
     *
     * @return array<string, mixed>
     */
    public static function organizationReference(): array
    {
        $base = rtrim((string) config('app.url'), '/');

        return [
            '@type' => 'Organization',
            'name' => (string) (SiteSettings::all()['website_name'] ?? 'CNDD ONG'),
            'url' => $base . '/',
        ];
    }

    /**
     * Schéma Event pour un événement (uniquement les champs réellement renseignés).
     *
     * @return array<string, mixed>
     */
    public static function eventSchema(\App\Models\Event $event, ?string $pageUrl = null): array
    {
        $base = rtrim((string) config('app.url'), '/');
        $pageUrl ??= $base . route('front.events.index', [], false);
        $schema = [
            '@type' => 'Event',
            'name' => (string) $event->title,
            'url' => $pageUrl,
            'organizer' => self::organizationReference(),
        ];

        if ($event->event_date) {
            $schema['startDate'] = \Illuminate\Support\Carbon::parse($event->event_date)->toIso8601String();
        }
        if (! empty($event->description)) {
            $schema['description'] = self::excerpt((string) $event->description, 300);
        }
        if (! empty($event->location)) {
            $schema['location'] = ['@type' => 'Place', 'name' => (string) $event->location, 'address' => (string) $event->location];
        }
        if (! empty($event->banner)) {
            $schema['image'] = asset('storage/' . ltrim((string) $event->banner, '/'));
        }

        return $schema;
    }

    /**
     * Schéma JobPosting pour une offre d'emploi.
     * Hypothèse documentée : le pays du lieu de travail est le Bénin (BJ), pays de l'ONG.
     *
     * @return array<string, mixed>
     */
    public static function jobPostingSchema(\App\Models\JobPost $job, string $pageUrl): array
    {
        $base = rtrim((string) config('app.url'), '/');
        $types = ['full-time' => 'FULL_TIME', 'part-time' => 'PART_TIME', 'contract' => 'CONTRACTOR', 'internship' => 'INTERN'];

        $org = SiteSettings::all();
        $schema = [
            '@type' => 'JobPosting',
            'title' => (string) $job->title,
            'description' => HtmlSanitizer::clean((string) $job->description),
            'url' => $pageUrl,
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => (string) ($org['website_name'] ?? 'CNDD ONG'),
                'sameAs' => $base . '/',
            ],
        ];

        if ($job->created_at) {
            $schema['datePosted'] = $job->created_at->toDateString();
        }
        if ($job->deadline) {
            $schema['validThrough'] = \Illuminate\Support\Carbon::parse($job->deadline)->endOfDay()->toIso8601String();
        }
        if (isset($types[$job->job_type])) {
            $schema['employmentType'] = $types[$job->job_type];
        }
        if (! empty($job->location)) {
            $schema['jobLocation'] = [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => (string) $job->location,
                    'addressCountry' => 'BJ',
                ],
            ];
        }

        return $schema;
    }

    /** Extrait texte brut, sans balises, tronqué proprement sur un mot. */
    public static function excerpt(?string $html, int $limit = 155): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        return Str::limit($text, $limit, '…', true);
    }

    /** Encodage JSON-LD sûr pour une insertion dans <script> (échappe < > & ' "). */
    public static function json(array $data): string
    {
        return (string) json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
        );
    }

    /** URL absolue d'un média : accepte une URL complète, un chemin du disque public, ou retombe sur l'image par défaut. */
    private function absoluteImage(?string $image): string
    {
        if ($image) {
            if (preg_match('#^https?://#i', $image)) {
                return $image;
            }

            return asset('storage/' . ltrim($image, '/'));
        }

        if (is_file(public_path('assets/images/logo/og-default.jpg'))) {
            return asset('assets/images/logo/og-default.jpg');
        }

        return $this->logoUrl(SiteSettings::all());
    }

    /** URL du logo : celui des paramètres s'il existe sur le disque, sinon le logo du thème. */
    public function logoUrl($settings): string
    {
        $logo = $settings['logo'] ?? null;
        if ($logo && is_file(public_path('storage/' . ltrim((string) $logo, '/')))) {
            return asset('storage/' . ltrim((string) $logo, '/'));
        }

        return asset('assets/images/logo/logo.png');
    }

    private function isoDate(mixed $value): ?string
    {
        if (! $value) {
            return null;
        }
        try {
            return \Illuminate\Support\Carbon::parse($value)->toIso8601String();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Organisation (NGO) : uniquement des données réellement présentes dans les paramètres.
     *
     * @return array<string, mixed>
     */
    private function organization($settings, string $siteName, string $baseUrl): array
    {
        $org = [
            '@type' => 'NGO',
            '@id' => $baseUrl . '/#organization',
            'name' => $siteName,
            'url' => $baseUrl . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $this->logoUrl($settings),
            ],
        ];

        if (! empty($settings['slogan'])) {
            $org['slogan'] = (string) $settings['slogan'];
        }
        if (! empty($settings['contact_email'])) {
            $org['email'] = (string) $settings['contact_email'];
        }
        if (! empty($settings['phone'])) {
            $org['telephone'] = (string) $settings['phone'];
        }
        if (! empty($settings['address'])) {
            $org['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => (string) $settings['address'],
                'addressCountry' => 'BJ',
            ];
        }

        $socials = json_decode((string) ($settings['socials'] ?? '{}'), true) ?: [];
        $sameAs = array_values(array_filter(
            array_map(fn ($u) => is_string($u) ? trim($u) : '', $socials),
            fn ($u) => preg_match('#^https?://#i', $u) === 1
        ));
        if ($sameAs) {
            $org['sameAs'] = $sameAs;
        }

        return $org;
    }

    /**
     * @param array<string, mixed> $organization
     * @param array<string, mixed> $page
     * @return array<string, mixed>
     */
    private function buildJsonLd(array $organization, string $siteName, string $baseUrl, string $canonical, ?string $routeName, array $page, string $shortTitle, string $description, int $pageNumber): array
    {
        $blocks = [
            $organization,
            [
                '@type' => 'WebSite',
                '@id' => $baseUrl . '/#website',
                'url' => $baseUrl . '/',
                'name' => $siteName,
                'inLanguage' => 'fr',
                'publisher' => ['@id' => $baseUrl . '/#organization'],
            ],
        ];

        // Fil d'Ariane (JSON-LD), sauf sur l'accueil.
        $crumbs = $this->data['breadcrumb'] ?? $this->autoBreadcrumb($routeName, $shortTitle);
        if (count($crumbs) > 1) {
            $items = [];
            foreach (array_values($crumbs) as $i => $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ];
            }
            $blocks[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
        }

        // Pages de listing : CollectionPage.
        if (! empty($page['collection'])) {
            $blocks[] = [
                '@type' => 'CollectionPage',
                'name' => $shortTitle,
                'description' => $description,
                'url' => $canonical,
                'inLanguage' => 'fr',
                'isPartOf' => ['@id' => $baseUrl . '/#website'],
            ];
        }

        foreach ($this->schemas as $schema) {
            $blocks[] = $schema;
        }

        // Un seul bloc @graph : les références @id (Organization, WebSite) se résolvent dans le même document.
        return ['@context' => 'https://schema.org', '@graph' => $blocks];
    }

    /**
     * Fil d'Ariane automatique : Accueil > [parent] > page courante.
     *
     * @return list<array{name: string, url: string}>
     */
    private function autoBreadcrumb(?string $routeName, string $currentTitle): array
    {
        if (! $routeName || $routeName === 'front.home' || ! str_starts_with($routeName, 'front.')) {
            return [];
        }

        $base = rtrim((string) config('app.url'), '/');
        $crumbs = [['name' => 'Accueil', 'url' => $base . '/']];

        $meta = self::PAGES[$routeName] ?? [];
        $parent = $meta['parent'] ?? null;
        if ($parent) {
            $parentMeta = self::PAGES[$parent] ?? [];
            $crumbs[] = ['name' => $parentMeta['crumb'] ?? 'Page', 'url' => $base . route($parent, [], false)];
        }

        $crumbs[] = [
            'name' => $meta['crumb'] ?? preg_replace('/\s+–\s+Page\s+\d+$/u', '', $currentTitle),
            'url' => $base . (strtok((string) request()->getRequestUri(), '?') ?: '/'),
        ];

        return $crumbs;
    }
}
