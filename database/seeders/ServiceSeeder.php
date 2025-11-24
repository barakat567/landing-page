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
                'title' => [
                    'en' => 'Web Design',
                    'ar' => 'تصميم المواقع'
                ],
                'description' => [
                    'en' => 'Professional and attractive website designs',
                    'ar' => 'تصاميم مواقع إلكترونية احترافية وجذابة'
                ],
                'image' => 'images/services/web-design.jpg',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'app-development'],
            [
                'title' => [
                    'en' => 'App Development',
                    'ar' => 'تطوير التطبيقات'
                ],
                'description' => [
                    'en' => 'High-quality mobile and desktop applications',
                    'ar' => 'تطبيقات محمولة ومكتبية عالية الجودة'
                ],
                'image' => 'images/services/app-development.jpg',
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'digital-marketing'],
            [
                'title' => [
                    'en' => 'Digital Marketing',
                    'ar' => 'التسويق الرقمي'
                ],
                'description' => [
                    'en' => 'Innovative marketing strategies to attract clients',
                    'ar' => 'استراتيجيات تسويقية مبتكرة لجذب العملاء'
                ],
                'image' => 'images/services/digital-marketing.jpg',
            ]
        );
    }
}
