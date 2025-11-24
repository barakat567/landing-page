<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Footer;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        return response()->json(Footer::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'contactInfo' => 'nullable|array',
            'socialLinks' => 'nullable|array',
            'navLinks' => 'nullable|array',
            'copyright' => 'nullable|string',
        ]);

        $data = $request->only(['logo', 'description', 'copyright']);

        if ($request->has('contactInfo')) {
            $contactInfo = array_values(array_filter($request->contactInfo, function($item) {
                return !empty($item['text']) || !empty($item['label']);
            }));
            $data['contactInfo'] = $contactInfo;
        }

        if ($request->has('socialLinks')) {
            $socialLinks = array_values(array_filter($request->socialLinks, function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
            $data['socialLinks'] = $socialLinks;
        }

        if ($request->has('navLinks')) {
            $navLinks = array_values(array_filter($request->navLinks, function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
            $data['navLinks'] = $navLinks;
        }

        $footer = Footer::create($data);
        return response()->json($footer, 201);
    }

    public function show(Footer $footer)
    {
        return response()->json($footer);
    }

    public function update(Request $request, Footer $footer)
    {
        $request->validate([
            'logo' => 'nullable|string',
            'description' => 'nullable|array',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'contactInfo' => 'nullable|array',
            'socialLinks' => 'nullable|array',
            'navLinks' => 'nullable|array',
            'copyright' => 'nullable|array',
            'copyright.ar' => 'nullable|string',
            'copyright.en' => 'nullable|string',
        ]);

        $data = $request->only(['logo']);

        // Handle translations
        if ($request->has('description')) {
            foreach ($request->description as $locale => $value) {
                $footer->setTranslation('description', $locale, $value);
            }
        }

        if ($request->has('copyright')) {
            foreach ($request->copyright as $locale => $value) {
                $footer->setTranslation('copyright', $locale, $value);
            }
        }

        // Handle translation updates from dashboard
        $translationFields = [
            'footer_contact_us_ar' => ['contact_us', 'ar'],
            'footer_contact_us_en' => ['contact_us', 'en'],
            'footer_quick_links_ar' => ['quick_links', 'ar'],
            'footer_quick_links_en' => ['quick_links', 'en'],
            'footer_follow_us_ar' => ['follow_us', 'ar'],
            'footer_follow_us_en' => ['follow_us', 'en'],
            'footer_more_ar' => ['more', 'ar'],
            'footer_more_en' => ['more', 'en'],
            'footer_newsletter_ar' => ['newsletter_text', 'ar'],
            'footer_newsletter_en' => ['newsletter_text', 'en'],
        ];

        foreach ($translationFields as $field => $translation) {
            if ($request->has($field)) {
                \App\Models\Translation::setTranslation($translation[0], $request->$field, $translation[1], 'landing');
            }
        }

        if ($request->has('contactInfo')) {
            $contactInfo = array_values(array_filter($request->contactInfo, function($item) {
                return !empty($item['text']) || !empty($item['label']);
            }));
            $data['contactInfo'] = $contactInfo;
        }

        if ($request->has('socialLinks')) {
            $socialLinks = array_values(array_filter($request->socialLinks, function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
            $data['socialLinks'] = $socialLinks;
        }

        if ($request->has('navLinks')) {
            $navLinks = array_values(array_filter($request->navLinks, function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
            $data['navLinks'] = $navLinks;
        }

        $footer->update($data);

        if (request()->expectsJson()) {
            return response()->json($footer);
        } else {
            return redirect()->back()->with('success', 'تم تحديث قسم الفوتر بنجاح!');
        }
    }

    public function destroy(Footer $footer)
    {
        $footer->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
