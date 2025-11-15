<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Studio;

class StudioSeeder extends Seeder
{
    public function run()
    {
        Studio::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Our Studio',
                'body' => 'Explore our creative workspace and amazing projects.',
                'imageWide' => 'studio/wide-sample.jpg',
                'imageTall' => 'studio/tall-sample.jpg',
                'cta_link' => '#',
                'cta_text' => 'Learn More',
            ]
        );
    }
}
