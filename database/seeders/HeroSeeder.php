<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hero;

class HeroSeeder extends Seeder
{
    public function run()
    {
        Hero::updateOrCreate(
            ['id' => 1],
            [
                'title' => json_encode(['en' => 'Welcome to Our Studio', 'ar' => 'مرحبا بك في موقعنا']),
                'description' => json_encode(['en' => 'We create awesome digital experiences for modern businesses.', 'ar' => 'نقدم أفضل الخدمات لعملائنا']),
                'badge' => 'New',
                'title_color' => '#FFFFFF',
            ]
        );
    }
}
