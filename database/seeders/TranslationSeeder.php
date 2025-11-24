<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Translation;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = [
            // English translations
            'en' => [
                // Navigation
                'home' => 'Home',
                'studio' => 'Studio',
                'services' => 'Services',
                'trusted' => 'Trusted',
                'contact' => 'Contact',

                // Services Section
                'our_services' => 'Our Services',
                'all' => 'All',
                'events' => 'Events',
                'activations' => 'Activations',
                'printings' => 'Printings',

                // Contact Section
                'get_in_touch' => 'Get in Touch',
                'contact_description' => 'Ready to bring your ideas to life? Let\'s create something amazing together.',
                'your_name' => 'Your Name',
                'your_email' => 'Your Email',
                'your_phone' => 'Your Phone',
                'your_message' => 'Your Message',
                'send_message_btn' => 'Send Message',

                // Footer
                'contact_us' => 'Contact Us',
                'quick_links' => 'Quick Links',
                'follow_us' => 'Follow Us',
                'more' => 'More',
                'newsletter_text' => 'Subscribe to our newsletter to get the latest updates',
            ],

            // Arabic translations
            'ar' => [
                // Navigation
                'home' => 'الرئيسية',
                'studio' => 'الاستوديو',
                'services' => 'الخدمات',
                'trusted' => 'الموثوقون',
                'contact' => 'اتصل بنا',

                // Services Section
                'our_services' => 'خدماتنا',
                'all' => 'الكل',
                'events' => 'الفعاليات',
                'activations' => 'التفعيلات',
                'printings' => 'الطباعة',

                // Contact Section
                'get_in_touch' => 'تواصل معنا',
                'contact_description' => 'جاهز لإحياء أفكارك؟ دعونا نخلق شيئًا رائعًا معًا.',
                'your_name' => 'اسمك',
                'your_email' => 'بريدك الإلكتروني',
                'your_phone' => 'هاتفك',
                'your_message' => 'رسالتك',
                'send_message_btn' => 'إرسال الرسالة',

                // Footer
                'contact_us' => 'اتصل بنا',
                'quick_links' => 'روابط سريعة',
                'follow_us' => 'تابعنا',
                'more' => 'المزيد',
                'newsletter_text' => 'اشترك في نشرتنا الإخبارية للحصول على آخر التحديثات',
            ],
        ];

        foreach ($translations as $locale => $keys) {
            foreach ($keys as $key => $value) {
                Translation::updateOrCreate(
                    ['key' => $key, 'locale' => $locale, 'group' => 'landing'],
                    ['value' => $value]
                );
            }
        }
    }
}
