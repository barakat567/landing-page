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
    public function apiContent()
    {
        $hero = Hero::first();
        $studio = Studio::first();
        $services = Service::first();
        $trusted = Trusted::first();
        $contact = Contact::first();

        // Convert image paths to full URLs for frontend
        if ($hero && $hero->background_image) {
            $hero->background_image = url(\Illuminate\Support\Facades\Storage::url($hero->background_image));
        }

        return response()->json([
            'hero' => $hero,
            'studio' => $studio,
            'services' => $services ? $services->items : [], // array جاهز
            'trusted' => $trusted,
            'contact' => $contact,
        ]);
    }
}
