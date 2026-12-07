<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                // Correspond à l'image 1 : Présentation officielle à la Mairie
                'title' => 'Lancement institutionnel du projet de conservation',
                'description' => 'Présentation officielle du projet de sauvegarde du singe à ventre rouge aux autorités locales et partenaires. Cet événement marque le début de notre collaboration stratégique pour la forêt de Hlanzoun.',
                'location' => 'Mairie de Zogbodomey',
                'type' => 'conference', // Modifié pour correspondre à la BDD
                'event_date' => now()->addDays(5),
                'banner' => 'events/event_1.jpeg',
            ],
            [
                // Correspond à l'image 2 : Photo de groupe avec la communauté
                'title' => 'Atelier de mobilisation communautaire',
                'description' => 'Rencontre d\'engagement avec les associations locales pour définir les rôles dans la protection de notre biodiversité. L\'implication active des populations riveraines est le moteur principal de notre démarche.',
                'location' => 'Hlanzoun, Bénin',
                'type' => 'commemoration', // Modifié pour correspondre à la BDD
                'event_date' => now()->addDays(15),
                'banner' => 'events/event_2.jpeg',
            ],
            [
                // Correspond à l'image 3 : Extérieur avec la banderole GDT/ACC et les plants
                'title' => 'Formation en Gestion Durable des Terres (GDT)',
                'description' => 'Session de renforcement des capacités destinée aux producteurs locaux pour adapter leurs pratiques au changement climatique. Une distribution de jeunes plants a clôturé cet atelier axé sur l\'agroforesterie.',
                'location' => 'Zone rurale de Zogbodomey',
                'type' => 'conference', // Modifié pour correspondre à la BDD
                'event_date' => now()->addMonths(1),
                'banner' => 'events/event_3.jpeg',
            ],
            [
                // Correspond à l'image 4 : Consultation villageoise sous le préau
                'title' => 'Consultation villageoise participative',
                'description' => 'Séance d\'échange direct avec les habitants pour intégrer leurs réalités dans la stratégie de conservation. Ce dialogue de proximité garantit des solutions acceptées par tous pour la faune locale.',
                'location' => 'Village riverain de la forêt',
                'type' => 'commemoration', // Modifié pour correspondre à la BDD
                'event_date' => now()->addMonths(2),
                'banner' => 'events/event_4.jpeg',
            ],
        ];

        foreach ($events as $e) {
            Event::create(array_merge($e, [
                'slug' => Str::slug($e['title']),
                'is_published' => true
            ]));
        }
    }
}