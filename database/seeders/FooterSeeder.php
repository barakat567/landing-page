<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Footer;

class FooterSeeder extends Seeder
{
    public function run()
    {
        Footer::updateOrCreate(
            ['id' => 1],
            [
                'logo' => 'AdvertisUp',
                'description' => 'A advanced, full-service advertising agency that blends creativity with data.',
                'contactInfo' => json_encode([
                    ['icon' => '/phone.svg', 'text' => '+1 (555) 123-4567', 'label' => 'Phone'],
                    ['icon' => '/email.svg', 'text' => 'info@advertisup.com', 'label' => 'Email'],
                    ['icon' => '/location.svg', 'text' => '123 Main St, City, State', 'label' => 'Address']
                ]),
                'socialLinks' => json_encode([
                    ['href' => 'https://facebook.com', 'icon' => '/facebook.svg', 'label' => 'Facebook'],
                    ['href' => 'https://twitter.com', 'icon' => '/twitter.svg', 'label' => 'Twitter'],
                    ['href' => 'https://linkedin.com', 'icon' => '/linkedin.svg', 'label' => 'LinkedIn']
                ]),
                'navLinks' => json_encode([
                    ['href' => '#', 'label' => 'Home'],
                    ['href' => '#services', 'label' => 'Services'],
                    ['href' => '#about', 'label' => 'About'],
                    ['href' => '#contact', 'label' => 'Contact']
                ]),
                'copyright' => '© 2025 AdvertisUp. All rights reserved.'
            ]
        );
    }
}
