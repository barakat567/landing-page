<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        Service::updateOrCreate(
            ['slug' => 'web-design'],
            [
                'title' => 'Web Design',
                'description' => 'Professional and attractive website designs',
                'image' => 'services/web-design.jpg',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'app-development'],
            [
                'title' => 'App Development',
                'description' => 'High-quality mobile and desktop applications',
                'image' => 'services/app-development.jpg',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'digital-marketing'],
            [
                'title' => 'Digital Marketing',
                'description' => 'Innovative marketing strategies to attract clients',
                'image' => 'services/digital-marketing.jpg',
            ]
        );
    }
}
