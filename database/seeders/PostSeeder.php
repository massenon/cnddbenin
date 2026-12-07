<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Création ou récupération de catégories adaptées
        $catConservation = Category::where('slug', 'conservation')->first() ?? Category::create(['name' => 'Conservation', 'slug' => 'conservation', 'type' => 'blog']);
        $catEducation = Category::where('slug', 'education')->first() ?? Category::create(['name' => 'Éducation', 'slug' => 'education', 'type' => 'blog']);

        $posts = [
            [
                // Correspond à l'image 1 : Animateurs montrant des affiches et des plants aux enfants
                'title' => 'Sensibilisation des écoliers à la faune locale',
                'content' => 'Nos animateurs interviennent auprès des enfants pour leur faire découvrir les espèces emblématiques de la forêt de Hlanzoun. Cette séance d\'échange autour des jeunes plants prépare la future génération à la préservation de son écosystème.',
                'image' => 'blog/post_1.jpeg',
                'category_id' => $catEducation->id,
            ],
            [
                // Correspond à l'image 2 : Un enfant plante un arbre sous la supervision d'un animateur
                'title' => 'Atelier pratique de reboisement avec la jeunesse',
                'content' => 'Les écoliers des villages riverains ont mis les mains dans la terre pour planter activement de nouveaux arbres. Cette action concrète vise à restaurer l\'habitat naturel des espèces menacées tout en éduquant les plus jeunes.',
                'image' => 'blog/post_2.jpeg',
                'category_id' => $catConservation->id,
            ],
            [
                // Correspond à l'image 3 : Échange direct entre un membre de l'équipe et un jeune garçon
                'title' => 'Échanges de proximité pour la conservation',
                'content' => 'Le dialogue continu avec les enfants des communautés locales est au cœur de notre stratégie d\'implication communautaire. Chaque échange permet de renforcer leur intérêt et de les sensibiliser à la protection du singe à ventre rouge.',
                'image' => 'blog/post_3.jpeg',
                'category_id' => $catEducation->id,
            ],
            [
                // Correspond à l'image 4 : Session de formation d'un groupe de jeunes en t-shirts blancs
                'title' => 'Formation des volontaires locaux',
                'content' => 'Les jeunes de la communauté ont participé à une session de renforcement des capacités pour mieux accompagner nos actions de terrain. Ces volontaires engagés deviennent ainsi de véritables ambassadeurs de la biodiversité dans leurs villages.',
                'image' => 'blog/post_4.jpeg',
                'category_id' => $catConservation->id,
            ],
        ];

        foreach ($posts as $p) {
            Post::create([
                'title' => $p['title'],
                'slug' => Str::slug($p['title']),
                'content' => $p['content'],
                'image' => $p['image'],
                'category_id' => $p['category_id'],
                'is_published' => true,
                'published_at' => now(),
            ]);
        }
    }
}