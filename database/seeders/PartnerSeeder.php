<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            ['name' => 'Re:wild', 'type' => 'technique', 'link' => 'https://www.rewild.org'],
            ['name' => 'Global Environment Facility (GEF)', 'type' => 'financier', 'link' => 'https://www.thegef.org'],
            ['name' => 'The Mohamed bin Zayed Species Conservation Fund', 'type' => 'financier', 'link' => 'https://www.speciesconservation.org'],
            ['name' => 'Indianapolis Zoo', 'type' => 'technique', 'link' => 'https://www.indianapoliszoo.com'],
            ['name' => 'IUCN SSC', 'type' => 'technique', 'link' => 'https://www.iucn.org/ssc'],
            ['name' => 'Primate Action Fund', 'type' => 'financier', 'link' => '#'],
        ];

        foreach ($partners as $p) {
            Partner::updateOrCreate(
                ['name' => $p['name']],
                [
                    'type' => $p['type'],
                    'link' => $p['link'],
                    'logo' => 'partners/default.png'
                ]
            );
        }
    }
}