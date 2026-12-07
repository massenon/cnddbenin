<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            InterventionDomainSeeder::class,
            SliderSeeder::class,
            ProjectSeeder::class,
            PartnerSeeder::class,
            ObjectiveSeeder::class,
            PostSeeder::class,
            EventSeeder::class,
            LegalPagesSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
