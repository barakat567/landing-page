<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            HeroSeeder::class,
            StudioSeeder::class,
            ServiceSeeder::class,
            TrustedSeeder::class,
            ContactSeeder::class,
            FooterSeeder::class,
            TranslationSeeder::class,
        ]);
    }
}
