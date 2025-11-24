<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Hero;
use App\Models\Studio;
use App\Models\Service;
use App\Models\Trusted;
use App\Models\Contact;
use App\Models\Client;
use App\Models\Footer;
use App\Models\Setting;
use App\Models\ContactSubmission;

class LandingController extends Controller
{
    public function index()
    {
        // Set locale from session or default
        $locale = Session::get('locale', config('app.locale', 'en'));
        if (in_array($locale, ['en', 'ar'])) {
            app()->setLocale($locale);
        }

        // جلب البيانات من قاعدة البيانات
        $hero = Hero::first();
        // background_image is already a full URL from the accessor, no need to process it
        if ($hero) {
            // Build metrics including currencies
            $metrics = $hero->metrics ?? [];
            if ($hero->currency1) $metrics['Currency 1'] = $hero->currency1;
            if ($hero->currency2) $metrics['Currency 2'] = $hero->currency2;
            if ($hero->currency3) $metrics['Currency 3'] = $hero->currency3;
            $hero->metrics = $metrics;

            // Handle video: check if there's a video file from media library, otherwise use the video URL field
            if ($hero->video_url) {
                // Video file uploaded via Spatie Media Library
                $hero->video = $hero->video_url;
            } elseif ($hero->video && !str_starts_with($hero->video, 'http')) {
                // Video path that needs asset() wrapper
                $hero->video = asset('storage/' . $hero->video);
            }
            // If video is already a full URL, leave it as is
        }
        $studio = Studio::first();
        if ($studio) {
            if ($studio->imageWide) $studio->imageWide = asset('storage/' . $studio->imageWide);
            if ($studio->imageTall) $studio->imageTall = asset('storage/' . $studio->imageTall);
            if ($studio->background_image) $studio->background_image = asset('storage/' . $studio->background_image);
            if ($studio->images) {
                $images = json_decode($studio->images, true);
                if (is_array($images)) {
                    $studio->images = array_map(function($image) {
                        return asset('storage/' . $image);
                    }, $images);
                } else {
                    $studio->images = [];
                }
            } else {
                $studio->images = [];
            }
        }
        $services = Service::all()->map(function ($service) {
            // image_url is already a full URL from the accessor (getFullUrl), no need to process it
            // If image_url is null, try to use the old image field as fallback
            if (!$service->image_url && $service->image) {
                if (str_starts_with($service->image, 'slider/') || str_starts_with($service->image, 'images/')) {
                    $service->image_url = asset($service->image);
                } else {
                    $service->image_url = asset('storage/' . $service->image);
                }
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
                'image' => asset('logos/' . $logo),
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

        if ($trusted) {
            $trusted->logos = $logos;
        }
        $clients = Client::all();
        $contact = Contact::first();
        $footer = Footer::first();

        $settings = [
            'primary_color' => Setting::get('primary_color', '#FF6B35'),
            'secondary_color' => Setting::get('secondary_color', '#FF8B42'),
            'accent_color' => Setting::get('accent_color', '#FFD23F'),
            'text_primary' => Setting::get('text_primary', '#FFFFFF'),
            'text_secondary' => Setting::get('text_secondary', '#F8F9FA'),
            'background_primary' => Setting::get('background_primary', '#000000'),
            'background_secondary' => Setting::get('background_secondary', '#1A1A1A'),
        ];

        // إرسالها إلى واجهة الفرونت
        return view('landing.index', compact('hero', 'studio', 'services', 'trusted', 'contact', 'clients', 'footer', 'settings'));
    }

    public function services()
    {
        $services = Service::all();
        return view('services', compact('services'));
    }

    public function contact(Request $request)
    {
        \Log::info('Contact form submitted', $request->all());

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'message' => 'required|string',
            ]);

            ContactSubmission::create($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.'
                ]);
            }

            return back()->with('success', 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'يرجى تصحيح الأخطاء التالية:',
                    'errors' => $e->errors()
                ], 422);
            }

            throw $e;
        }
    }
}
