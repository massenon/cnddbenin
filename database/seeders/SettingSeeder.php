<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identité
            ['key' => 'website_name', 'value' => 'Communautés Nature et Développement Durable (CNDD)'],
            ['key' => 'slogan', 'value' => 'Protéger la nature, améliorer la vie'],
            ['key' => 'address', 'value' => 'Cotonou, République du Bénin'],
            ['key' => 'contact_email', 'value' => 'contact@cndd-benin.org'],
            ['key' => 'phone', 'value' => '+229 21 00 00 00'],
            ['key' => 'registration_number', 'value' => 'N° 2/045/MISP/DC/SGM/DAIC/SAAP-ASSOC'],
            
            // Article 7, 8 et 9
            ['key' => 'vision', 'value' => 'Des communautés rurales résilientes, justes et prospères, vivant dignement dans un environnement sain et protégé, grâce à une gestion durable de l’environnement et des ressources.'],
            ['key' => 'mission', 'value' => 'Contribuer, aux côtés des communautés locales, à un développement durable, inclusif et résilient qui protège la nature tout en améliorant les conditions de vie et la sécurité alimentaire des populations.'],
            ['key' => 'objectives', 'value' => 'de contribuer à la protection de l’environnement et à la promotion d’un développement durable et inclusif au profit des communautés locales, en particulier les femmes, les jeunes et les groupes vulnérables'],
            
            // Technique & Réseaux
            ['key' => 'google_analytics_id', 'value' => 'G-CNDD2026'],
            ['key' => 'socials', 'value' => json_encode([
                'fb' => 'https://facebook.com/cnddbenin',
                'tw' => 'https://twitter.com/cnddbenin',
                'ln' => 'https://linkedin.com/company/cnddbenin'
            ])],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], ['value' => $s['value']]);
        }
    }
}
