<?php

namespace Database\Seeders;

use App\Models\InterventionDomain;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InterventionDomainSeeder extends Seeder
{
    public function run(): void
    {
        $domains = [
            [
                'title' => 'Agriculture durable',
                'icon' => 'fi-rr-leaf',
                'desc' => 'Nous accompagnons les petits exploitants dans l’adoption de pratiques agroécologiques modernes afin de sécuriser durablement la production alimentaire tout en préservant la santé des écosystèmes ruraux.'
            ],
            [
                'title' => 'Changement climatique',
                'icon' => 'fi-rr-cloud-sun',
                'desc' => 'Nous renforçons les capacités d’adaptation des populations face aux risques climatiques majeurs comme les inondations précoces, en développant des infrastructures résilientes et une conscience écologique collective.'
            ],
            [
                'title' => 'Environnement et forêts',
                'icon' => 'fi-rr-tree',
                'desc' => 'Notre action se concentre sur la restauration des paysages forestiers dégradés et la protection rigoureuse de la biodiversité terrestre via une gestion communautaire des ressources naturelles.'
            ],
            [
                'title' => 'Réduction de la pauvreté',
                'icon' => 'fi-rr-bank',
                'desc' => 'Nous favorisons l’autonomisation économique des ménages les plus vulnérables par le développement d’activités génératrices de revenus durables, garantissant ainsi une sortie digne et pérenne de l’insécurité.'
            ],
            [
                'title' => 'Sécurité alimentaire',
                'icon' => 'fi-rr-wheat',
                'desc' => 'Garantir un accès permanent à une alimentation saine et diversifiée demeure notre priorité absolue, en soutenant les circuits courts et la résilience nutritionnelle des familles paysannes.'
            ],
            [
                'title' => 'Social',
                'icon' => 'fi-rr-users',
                'desc' => 'Nous mettons en œuvre des programmes globaux d’appui à l’éducation inclusive et à la santé communautaire pour assurer un épanouissement humain harmonieux au sein des territoires.'
            ],
            [
                'title' => 'Genre et inclusion sociale',
                'icon' => 'fi-rr-venus-mars',
                'desc' => 'La valorisation du leadership des femmes et des jeunes est au centre de nos interventions transversales, assurant une équité fondamentale dans l’accès aux opportunités de développement.'
            ],
            [
                'title' => 'Innovation numérique',
                'icon' => 'fi-rr-computer',
                'desc' => 'Nous développons des solutions technologiques adaptées pour optimiser le suivi environnemental et l’accès à l’information agricole critique, plaçant ainsi l’innovation numérique au service des populations rurales.'
            ],
        ];

        foreach ($domains as $index => $d) {
            InterventionDomain::updateOrCreate(
                ['slug' => Str::slug($d['title'])],
                [
                    'title' => $d['title'],
                    'icon' => $d['icon'],
                    'description' => $d['desc'],
                    'image' => 'domains/default.jpg',
                    'order' => $index + 1
                ]
            );
        }
    }
}