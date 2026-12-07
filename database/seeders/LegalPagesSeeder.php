<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Protection des données',
                'slug' => 'protection-des-donnees',
                'content' => '
                    <h3>Engagement de l’ONG CNDD</h3>
                    <p>L’ONG CNDD accorde une importance capitale à la protection de la vie privée. Conformément à la législation en vigueur au Bénin (Loi n° 2017-20 portant Code du numérique), nous nous engageons à assurer la sécurité et la confidentialité des données personnelles de nos membres, volontaires et donateurs.</p>
                    
                    <h3>Collecte et Finalité</h3>
                    <p>Les données collectées via notre site (nom, email, téléphone) sont utilisées exclusivement pour :</p>
                    <ul>
                        <li>La gestion des candidatures au volontariat et à l’emploi.</li>
                        <li>L’envoi de notre newsletter institutionnelle.</li>
                        <li>Le suivi des promesses de dons et le remerciement des donateurs.</li>
                        <li>La coordination des ateliers et missions de terrain.</li>
                    </ul>

                    <h3>Vos Droits</h3>
                    <p>Conformément aux dispositions de l’APDP (Autorité de Protection des Données Personnelles du Bénin), vous disposez d’un droit d’accès, de rectification et d’opposition au traitement de vos données. Pour toute demande, contactez-nous à : <strong>contact@cndd-benin.org</strong>.</p>
                ',
            ],
            [
                'title' => 'Conditions d\'utilisation',
                'slug' => 'conditions-utilisation',
                'content' => '
                    <h3>1. Objet</h3>
                    <p>Les présentes conditions ont pour objet de définir les modalités d’accès et d’utilisation du site officiel de l’ONG CNDD.</p>
                    
                    <h3>2. Propriété Intellectuelle</h3>
                    <p>L’ensemble du contenu (textes, photographies de terrain, rapports de mission, logos) est la propriété exclusive de l’ONG CNDD ou de ses partenaires (Re:wild, GEF, etc.). Toute reproduction sans autorisation écrite préalable est strictement interdite.</p>

                    <h3>3. Responsabilité</h3>
                    <p>Bien que nous nous efforcions de fournir des informations précises sur nos projets de conservation, la CNDD ne saurait être tenue responsable des erreurs ou omissions. L’utilisation des informations disponibles sur le site se fait sous l’entière responsabilité de l’utilisateur.</p>

                    <h3>4. Droit Applicable</h3>
                    <p>Tout litige relatif à l’utilisation du site est soumis au droit béninois. En cas de différend, les tribunaux de Cotonou seront seuls compétents.</p>
                ',
            ],
            [
                'title' => 'Politique de confidentialité',
                'slug' => 'politique-confidentialite',
                'content' => '
                    <h3>Transparence et Confidentialité</h3>
                    <p>Cette politique détaille la manière dont l’ONG CNDD traite les informations collectées sur son site vitrine.</p>
                    
                    <h3>Données collectées automatiquement</h3>
                    <p>Nous utilisons des cookies analytiques (Google Analytics) pour mesurer l’audience de notre site et améliorer l’expérience de nos visiteurs. Ces données sont anonymisées et ne permettent pas de vous identifier personnellement.</p>

                    <h3>Partage des données</h3>
                    <p>L’ONG CNDD s’engage à ne jamais vendre, louer ou céder vos données personnelles à des tiers à des fins commerciales. Vos informations ne sont partagées qu’avec nos services internes ou nos partenaires techniques dans le cadre strict de l’exécution d’un projet ou d’une formation.</p>

                    <h3>Sécurité</h3>
                    <p>Nous mettons en œuvre des mesures de sécurité techniques (chiffrement SSL) et organisationnelles pour protéger vos données contre tout accès non autorisé, modification ou divulgation.</p>
                    
                    <h3>Mise à jour</h3>
                    <p>Cette politique peut être modifiée pour refléter les évolutions de nos activités. Nous vous invitons à la consulter régulièrement.</p>
                ',
            ]
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'is_active' => true,
                    'banner_image' => 'pages/banner-page-cndd.jpeg'
                ]
            );
        }
    }
}