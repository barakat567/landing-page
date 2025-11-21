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
                'title' => json_encode(['ar' => 'مرحبا بك في موقعنا']),
                'description' => json_encode(['ar' => 'نقدم أفضل الخدمات لعملائنا']),
                'image' => 'hero/default-hero.jpg', // ضع صورة افتراضية في storage/app/public/hero/
            ]
        );
    }
}
