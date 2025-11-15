<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Hero;
use App\Models\Studio;
use App\Models\Service;
use App\Models\Trusted;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Footer;
use App\Models\Setting;

Route::get('/content', function () {
    $hero = Hero::first();
    if ($hero && $hero->background_image) {
        $hero->background_image = 'http://127.0.0.1:8000/storage/' . $hero->background_image;
    }
    if ($hero && $hero->video) {
        $hero->video = 'http://127.0.0.1:8000/storage/' . $hero->video;
    }
    $studio = Studio::first();
    if ($studio) {
        if ($studio->imageWide) $studio->imageWide = 'http://127.0.0.1:8000/storage/' . $studio->imageWide;
        if ($studio->imageTall) $studio->imageTall = 'http://127.0.0.1:8000/storage/' . $studio->imageTall;
        if ($studio->background_image) $studio->background_image = 'http://127.0.0.1:8000/storage/' . $studio->background_image;
    }
    $services = Service::all()->map(function ($service) {
        if (str_starts_with($service->image, 'slider/')) {
            $service->image = 'http://127.0.0.1:8000/' . $service->image;
        } else {
            $service->image = asset('storage/' . $service->image);
        }
        return $service;
    });
    $trusted = Trusted::first();
    $staticLogos = [
        'basata.svg',
        'cib.svg',
        'creaditagri.svg',
        'funday.svg',
        'globalstudy.svg',
        'golds.svg',
        'indrive.svg',
        'magribi.svg',
        'mentos.svg',
        'mosafer.svg',
        'soudi.svg',
        'tanmia.svg'
    ];

    $logos = collect($staticLogos)->map(function ($logo) {
        return [
            'image' => '/logos/' . $logo,
            'alt' => 'Client logo',
            'key' => $logo
        ];
    })->toArray();

    // If logos_order exists, reorder the logos
    if ($trusted && $trusted->logos_order) {
        $order = $trusted->logos_order;
        $logos = collect($logos)->sortBy(function ($logo) use ($order) {
            $index = array_search($logo['key'], $order);
            return $index === false ? 999 : $index;
        })->values()->toArray();
    }

    $trusted->logos = $logos;
    $clients = Client::all();
    $contact = Contact::first();
    $footer = Footer::first();

    return response()->json([
        'hero' => $hero,
        'studio' => $studio,
        'services' => $services,
        'trusted' => $trusted,
        'clients' => $clients,
        'contact' => $contact,
        'footer' => $footer,
        'settings' => [
            'primary_color' => Setting::get('primary_color', '#FF6B35'),
            'secondary_color' => Setting::get('secondary_color', '#FF8B42'),
            'accent_color' => Setting::get('accent_color', '#FFD23F'),
            'text_primary' => Setting::get('text_primary', '#FFFFFF'),
            'text_secondary' => Setting::get('text_secondary', '#F8F9FA'),
            'background_primary' => Setting::get('background_primary', '#000000'),
            'background_secondary' => Setting::get('background_secondary', '#1A1A1A'),
        ],
    ]);
});

Route::get('/landing', function () {
    $hero = Hero::first();
    if ($hero && $hero->background_image) {
        $hero->background_image = 'http://127.0.0.1:8000/storage/' . $hero->background_image;
    }
    if ($hero && $hero->video) {
        $hero->video = 'http://127.0.0.1:8000/storage/' . $hero->video;
    }
    $studio = Studio::first();
    if ($studio) {
        if ($studio->imageWide && !str_starts_with($studio->imageWide, 'http')) {
            $studio->imageWide = 'http://127.0.0.1:8000/' . $studio->imageWide;
        }
        if ($studio->imageTall && !str_starts_with($studio->imageTall, 'http')) {
            $studio->imageTall = 'http://127.0.0.1:8000/' . $studio->imageTall;
        }
        if ($studio->background_image) $studio->background_image = 'http://127.0.0.1:8000/storage/' . $studio->background_image;
    }
    $services = Service::all()->map(function ($service) {
        // إذا كانت الصورة من مجلد slider، استخدم المسار المباشر
        if (str_starts_with($service->image, 'slider/')) {
            $service->image = 'http://127.0.0.1:8000/' . $service->image;
        } else {
            $service->image = asset('storage/' . $service->image);
        }
        return $service;
    });
    $trusted = Trusted::first();
    $staticLogos = [
        'basata.svg',
        'cib.svg',
        'creaditagri.svg',
        'funday.svg',
        'globalstudy.svg',
        'golds.svg',
        'indrive.svg',
        'magribi.svg',
        'mentos.svg',
        'mosafer.svg',
        'soudi.svg',
        'tanmia.svg'
    ];

    $trusted->logos = collect($staticLogos)->map(function ($logo) {
        return [
            'image' => '/logos/' . $logo,
            'alt' => 'Client logo'
        ];
    })->toArray();
    $clients = Client::all();
    $contact = Contact::first();
    $footer = Footer::first();

    return response()->json([
        'hero' => $hero,
        'studio' => $studio,
        'services' => $services,
        'trusted' => $trusted,
        'clients' => $clients,
        'contact' => $contact,
        'footer' => $footer,
        'locale' => 'en',
        'direction' => 'ltr',
    ]);
});

Route::get('/services', function () {
    return response()->json(Service::all());
});

Route::post('/contact', [App\Http\Controllers\LandingController::class, 'contact']);
