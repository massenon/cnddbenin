<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Création d'une catégorie par défaut si inexistante
        $cat = Category::firstOrCreate(['slug' => 'conservation'], ['name' => 'Conservation', 'type' => 'project']);

        $projects = [
            [
                'title' => 'Conservation du singe à ventre rouge à Hlanzoun',
                'project_number' => 'CNDD-PRJ-2024-001',
                'type' => 'Conservation & Faune',
                'amount_ttc' => 45000000,
                'intervention_zones' => ['Forêt de Hlanzoun', 'Zogbodomey', 'Toffo'],
                'objectives' => 'Impliquer les communautés dans la protection de Cercopithecus erythrogaster erythrogaster et restaurer son habitat naturel.',
                'description' => 'Ce projet vise à réduire la pression anthropique sur la forêt marécageuse de Hlanzoun en proposant des alternatives durables aux populations.',
                'start_date' => '2024-01-15',
                'end_date' => '2025-12-31',
                'status' => 'En cours',
                'thumbnail' => 'projects/conservation_singe.jpg'
            ],
            [
                'title' => 'Résilience et conservation du Pangolin à Hlanzoun',
                'project_number' => 'CNDD-PRJ-2024-002',
                'type' => 'Résilience Climatique',
                'amount_ttc' => 38000000,
                'intervention_zones' => ['Hlanzoun', 'Lalo'],
                'objectives' => 'Protéger le Phataginus tricuspis (Pangolin) et renforcer les capacités d’adaptation des riverains face aux inondations.',
                'description' => 'Une initiative de recherche-action pour stabiliser les écosystèmes et sécuriser les revenus des familles dépendantes de la forêt.',
                'start_date' => '2024-06-01',
                'end_date' => '2026-05-30',
                'status' => 'En cours',
                'thumbnail' => 'projects/conservation_pangolin.jpg'
            ]
        ];

        foreach ($projects as $p) {
            Project::create(array_merge($p, [
                'category_id' => 1,
            ]));
        }
    }
}