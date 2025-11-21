<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hero;
use App\Models\Studio;
use App\Models\Service;
use App\Models\Trusted;
use App\Models\Contact;

class ContentController extends Controller
{
    // لصفحة Dashboard Admin
    public function index()
    {
        return view('admin.dashboard', [
            'hero' => Hero::first(),
            'studio' => Studio::first(),
            'services' => Service::first(),
            'trusted' => Trusted::first(),
            'contact' => Contact::first(),
        ]);
    }

    // تحديث المحتوى من Dashboard
    public function update(Request $request)
    {
        // ✅ Hero
        $hero = Hero::firstOrNew([]);
        $hero->fill($request->input('hero', []));
        $hero->save();

        // ✅ Studio
        $studio = Studio::firstOrNew([]);
        $studio->fill($request->input('studio', []));
        $studio->save();

        // ✅ Services
        $services = Service::firstOrNew([]);
        $services->heading = $request->input('services.heading');
        $items = $request->input('services.items', '[]');

        // تأكد إن المخزن JSON صحيح
        if (is_string($items)) {
            $items = json_decode($items, true);
        }
        $services->items = $items;
        $services->save();

        // ✅ Trusted
        $trusted = Trusted::firstOrNew([]);
        $trusted->fill($request->input('trusted', []));
        $trusted->save();

        // ✅ Contact
        $contact = Contact::firstOrNew([]);
        $contact->fill($request->input('contact', []));
        $contact->save();

        return back()->with('success', 'Content updated successfully!');
    }

    // API Content JSON
    public function apiContent(Request $request)
    {
        $locale = $request->get('locale', app()->getLocale());

        // Ensure locale is valid
        if (!in_array($locale, ['en', 'ar'])) {
            $locale = 'en';
        }

        // Set the locale for this request
        app()->setLocale($locale);

        $hero = Hero::first();
        $studio = Studio::first();
        $services = Service::first();
        $trusted = Trusted::first();
        $contact = Contact::first();
        $footer = \App\Models\Footer::first();

        // Convert image paths to full URLs for frontend
        if ($hero && $hero->background_image) {
            $hero->background_image = url(\Illuminate\Support\Facades\Storage::url($hero->background_image));
        }

        // For services, we need to translate each service item
        $translatedServices = [];
        if ($services && $services->items) {
            foreach ($services->items as $service) {
                $translatedServices[] = [
                    'title' => $service['title'][$locale] ?? $service['title']['en'] ?? '',
                    'description' => $service['description'][$locale] ?? $service['description']['en'] ?? '',
                    'image' => $service['image'] ?? '',
                    'slug' => $service['slug'] ?? '',
                ];
            }
        }

        return response()->json([
            'hero' => $hero,
            'studio' => $studio,
            'services' => $translatedServices,
            'trusted' => $trusted,
            'contact' => $contact,
            'footer' => $footer,
            'current_locale' => $locale,
        ]);
    }
}
