<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Trusted;

class TrustedSeeder extends Seeder
{
    public function run()
    {
        Trusted::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'قسم العملاء الموثوق بهم',
                'description' => 'شركاءنا الموثوقون',
                'logos' => json_encode([
                    'trusted_logos/DXMy0ivBvUuPq6OdihfPvZJ1Pwm9RpKEbiYwC6Wp.jpg',
                    'trusted_logos/M2QFBuIcZaM4XzO1rZIbEy1UwVp5JNDgQtfIpVk6.jpg'
                ]),
            ]
        );
    }
}
