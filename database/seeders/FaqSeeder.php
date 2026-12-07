<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Questions fréquentes de départ. Non destructif : updateOrCreate sur la question,
 * donc relancer le seeder ne duplique rien et n'écrase pas les FAQ ajoutées ailleurs.
 * Contenu volontairement générique : à relire et compléter par l'équipe CNDD.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Qu’est-ce que le CNDD ?',
                'answer' => "Les Communautés Nature et Développement Durable (CNDD) forment une organisation non gouvernementale béninoise qui accompagne les communautés locales dans la protection de la nature et l'amélioration de leurs conditions de vie.",
            ],
            [
                'question' => 'Dans quels domaines intervenez-vous ?',
                'answer' => "Nos domaines d'intervention sont présentés sur la page « Nos domaines ». Chacun dispose d'une fiche détaillée avec les projets qui s'y rattachent.",
            ],
            [
                'question' => 'Comment devenir partenaire du CNDD ?',
                'answer' => "Écrivez-nous via la page Contact en choisissant le sujet « Devenir Partenaire ». Notre équipe reviendra vers vous pour échanger sur les modalités de collaboration.",
            ],
            [
                'question' => 'Comment devenir volontaire ?',
                'answer' => "Utilisez le formulaire de la page Contact en choisissant le sujet « Devenir Volontaire », en précisant vos disponibilités et vos compétences. Les offres ouvertes figurent aussi sur la page Recrutement.",
            ],
            [
                'question' => 'Comment soutenir vos actions ?',
                'answer' => "Vous pouvez nous soutenir depuis la page « Nous soutenir ». Pour toute autre forme de soutien (matériel, expertise, relais de nos actions), contactez-nous.",
            ],
            [
                'question' => 'Où trouver vos rapports d’activités et documents officiels ?',
                'answer' => "Les rapports d'activités et les documents légaux sont publiés dans les rubriques « Rapports d'activités » et « Documents légaux » du site.",
            ],
            [
                'question' => 'Comment postuler à une offre d’emploi ?',
                'answer' => "Consultez la page Recrutement, ouvrez l'offre qui vous intéresse et remplissez le formulaire de candidature en joignant votre CV. Seules les offres ouvertes et dont la date limite n'est pas dépassée acceptent des candidatures.",
            ],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                ['answer' => $faq['answer'], 'order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
