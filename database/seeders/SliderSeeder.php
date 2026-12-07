<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                // Correspond à l'image 1 : Photo de groupe avec les membres de la communauté et les partenaires
                'title' => 'Engagement Communautaire',
                'subtitle' => 'Forêt de Hlanzoun',
                'description' => 'Nous mobilisons les populations locales et nos partenaires pour la sauvegarde de notre biodiversité. Ensemble, nous unissons nos forces pour protéger la forêt marécageuse.',
                'image' => 'sliders/slider_1.jpeg',
                'btn1_text' => 'Nos Projets',
                'btn1_link' => '/nos-projets',
                'btn2_text' => 'Soutenir',
                'btn2_link' => '/donations',
                'order' => 1
            ],
            [
                // Correspond à l'image 2 : Animateur parlant à la foule d'enfants
                'title' => 'Sensibiliser la Jeunesse',
                'subtitle' => 'Éducation Environnementale',
                'description' => 'Nous initions les enfants des communautés locales aux enjeux vitaux de la conservation. Transmettre ce savoir aux nouvelles générations est essentiel pour un avenir durable.',
                'image' => 'sliders/slider_2.jpeg',
                'btn1_text' => 'Notre Vision',
                'btn1_link' => '/notre-ong',
                'btn2_text' => 'Volontariat',
                'btn2_link' => '/volontariat',
                'order' => 2
            ],
            [
                // Correspond à l'image 3 : Présentation d'images d'animaux/forêt aux enfants
                'title' => 'Protéger la Biodiversité',
                'subtitle' => 'Connaissance des Espèces',
                'description' => 'Nos équipes apprennent aux plus jeunes à reconnaître et à respecter la faune locale. La protection de notre patrimoine naturel commence par l\'éducation de nos enfants.',
                'image' => 'sliders/slider_3.jpeg',
                'btn1_text' => 'Nos Actions',
                'btn1_link' => '/nos-domaines',
                'btn2_text' => 'Galerie',
                'btn2_link' => '/galerie',
                'order' => 3
            ],
            [
                // Correspond à l'image 4 : Présentation du projet à la Mairie de Zogbodomey
                'title' => 'Sauver le Singe à Ventre Rouge',
                'subtitle' => 'Mairie de Zogbodomey',
                'description' => 'Nous collaborons étroitement avec les autorités locales pour le projet de conservation du Cercopithecus erythrogaster. L\'implication institutionnelle garantit le succès de nos actions sur le terrain.',
                'image' => 'sliders/slider_4.jpeg',
                'btn1_text' => 'Le Projet',
                'btn1_link' => '/actualites',
                'btn2_text' => 'Partenaires',
                'btn2_link' => '/notre-ong#partenaires',
                'order' => 4
            ],
            [
                // Correspond à l'image 5 : Les enfants mettent en terre un plant d'arbre
                'title' => 'Action de Reboisement',
                'subtitle' => 'Restaurer les Habitats',
                'description' => 'Les écoliers participent activement et concrètement à la plantation d\'arbres pour restaurer la forêt. Chaque plant mis en terre est un pas de plus vers la préservation de l\'écosystème.',
                'image' => 'sliders/slider_5.jpeg',
                'btn1_text' => 'Nous rejoindre',
                'btn1_link' => '/contact',
                'btn2_text' => 'Faire un don',
                'btn2_link' => '/nous-soutenir',
                'order' => 5
            ],
        ];

        foreach ($slides as $s) {
            Slider::create(array_merge($s, ['is_active' => true]));
        }
    }
}