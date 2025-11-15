<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run()
    {
        Contact::create([
            'address' => '123 Example Street, Cairo',
            'email' => 'info@example.com',
            'phone' => '0123456789',
            'map_link' => 'https://maps.google.com',
        ]);
    }
}
