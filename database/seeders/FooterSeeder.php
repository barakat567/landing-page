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
                'description' => json_encode([
                    'en' => 'A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity.',
                    'ar' => 'وكالة إعلانية متطورة وشاملة الخدمات تجمع بين الإبداع والبيانات. نحن نصمم الحملات التي لا تبدو جيدة فحسب، بل تحقق نتائج قابلة للقياس وتحويلات. مدفوعة بالإبداع.'
                ]),
                'contactInfo' => json_encode([
                    ['icon' => 'phone', 'text' => '+1 (555) 123-4567', 'label' => 'Phone'],
                    ['icon' => 'email', 'text' => 'info@advertisup.com', 'label' => 'Email'],
                    ['icon' => 'location', 'text' => '123 Main St, City, State', 'label' => 'Address'],
                    ['icon' => 'whatsapp', 'text' => '+1 (555) 123-4567', 'label' => 'WhatsApp']
                ]),
                'socialLinks' => json_encode([
                    ['href' => 'https://facebook.com', 'icon' => 'facebook', 'label' => 'Facebook'],
                    ['href' => 'https://linkedin.com', 'icon' => 'linkedin', 'label' => 'LinkedIn'],
                    ['href' => 'https://x.com', 'icon' => 'x', 'label' => 'X'],
                    ['href' => 'https://wa.me/1234567890', 'icon' => 'whatsapp', 'label' => 'WhatsApp']
                ]),
                'navLinks' => json_encode([
                    ['href' => '#hero', 'label' => 'home'],
                    ['href' => '#studio', 'label' => 'studio'],
                    ['href' => '#services', 'label' => 'services'],
                    ['href' => '#trusted', 'label' => 'trusted'],
                    ['href' => '#contact', 'label' => 'contact']
                ]),
                'copyright' => json_encode([
                    'en' => '© 2025 AdvertisUp. All rights reserved.',
                    'ar' => '© 2025 AdvertisUp. جميع الحقوق محفوظة.'
                ])
            ]
        );
    }
}
