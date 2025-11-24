<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use App\Models\Studio;
use App\Models\Service;
use App\Models\Trusted;
use App\Models\Contact;
use App\Models\Client;
use App\Models\Footer;
use App\Models\Setting;
use App\Models\Translation;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $hero = Hero::first();
        $studio = Studio::first();
        $services = Service::all();
        $trusted = Trusted::first();
        $contact = Contact::first();
        $clients = Client::all();
        $footer = Footer::first();

        return view('admin.dashboard', compact('hero','studio','services','trusted','contact','clients','footer'));
    }

    public function updateSettings(Request $request)
    {
        $colors = ['primary_color', 'secondary_color', 'accent_color', 'text_primary', 'text_secondary', 'background_primary', 'background_secondary'];

        foreach ($colors as $color) {
            if ($request->has($color)) {
                Setting::set($color, $request->input($color));
            }
        }

        return redirect()->back()->with('success', 'تم حفظ إعدادات الألوان بنجاح!');
    }

    public function updateTranslations(Request $request)
    {
        $request->validate([
            'translations' => 'required|array',
        ]);

        foreach ($request->translations as $group => $keys) {
            foreach ($keys as $key => $locales) {
                foreach ($locales as $locale => $value) {
                    Translation::setTranslation($key, $value, $locale, $group);
                }
            }
        }

        return redirect()->back()->with('success', 'تم تحديث الترجمات بنجاح!');
    }
}
