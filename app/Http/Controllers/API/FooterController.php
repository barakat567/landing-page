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
