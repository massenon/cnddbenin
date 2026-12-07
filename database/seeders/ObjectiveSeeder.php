<?php

namespace Database\Seeders;

use App\Models\Objective;
use Illuminate\Database\Seeder;

class ObjectiveSeeder extends Seeder
{
    public function run(): void
    {
        $objectives = [
            [
                'icon' => 'fi-rr-tree', 
                'content' => 'Promouvoir la préservation des écosystèmes (forêts, zones humides, terres agricoles, etc.) et la gestion durable des ressources naturelles.'
            ],
            [
                'icon' => 'fi-rr-leaf', 
                'content' => 'Soutenir le développement d’une agriculture durable respectueuse de l’environnement et des ressources naturelles.'
            ],
            [
                'icon' => 'fi-rr-bank', 
                'content' => 'Contribuer à la réduction de la pauvreté et au renforcement de la sécurité alimentaire des ménages ruraux, en particulier pour les femmes et les jeunes.'
            ],
            [
                'icon' => 'fi-rr-cloud-sun', 
                'content' => 'Contribuer au renforcement de la résilience des communautés face aux changements climatiques et aux risques associés (inondations, dégradation des terres).'
            ],
            [
                'icon' => 'fi-rr-microchip', 
                'content' => 'Promouvoir la recherche-action participative et l’usage d’innovations technologiques et numériques au service de l’environnement et du développement.'
            ],
            [
                'icon' => 'fi-rr-graduation-cap', 
                'content' => 'Renforcer les capacités et la conscience environnementale des communautés et des jeunes à travers la formation, l’éducation et la sensibilisation.'
            ],
            [
                'icon' => 'fi-rr-comments', 
                'content' => 'Soutenir la gouvernance locale et le dialogue multi-acteurs pour une meilleure prise en compte de l’environnement dans les plans de développement.'
            ],
            [
                'icon' => 'fi-rr-venus-mars', 
                'content' => 'Promouvoir l’égalité de genre et l’inclusion sociale en valorisant le leadership des femmes et des jeunes dans toutes les interventions de l’ONG.'
            ],
        ];

        foreach ($objectives as $index => $obj) {
            Objective::create([
                'content' => $obj['content'],
                'icon' => $obj['icon'],
                'order' => $index + 1
            ]);
        }
    }
}