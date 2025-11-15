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
        $data = $request->validate([
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'contactInfo' => 'nullable|array',
            'socialLinks' => 'nullable|array',
            'navLinks' => 'nullable|array',
            'copyright' => 'nullable|string',
        ]);

        if (isset($data['contactInfo'])) {
            $data['contactInfo'] = array_values(array_filter($data['contactInfo'], function($item) {
                return !empty($item['text']) || !empty($item['label']);
            }));
        }
        if (isset($data['socialLinks'])) {
            $data['socialLinks'] = array_values(array_filter($data['socialLinks'], function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
        }
        if (isset($data['navLinks'])) {
            $data['navLinks'] = array_values(array_filter($data['navLinks'], function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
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
        $data = $request->validate([
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'contactInfo' => 'nullable|array',
            'socialLinks' => 'nullable|array',
            'navLinks' => 'nullable|array',
            'copyright' => 'nullable|string',
        ]);

        // Clean up arrays (remove empty entries and reindex)
        if (isset($data['contactInfo'])) {
            $data['contactInfo'] = array_values(array_filter($data['contactInfo'], function($item) {
                return !empty($item['text']) || !empty($item['label']);
            }));
        }
        if (isset($data['socialLinks'])) {
            $data['socialLinks'] = array_values(array_filter($data['socialLinks'], function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
        }
        if (isset($data['navLinks'])) {
            $data['navLinks'] = array_values(array_filter($data['navLinks'], function($item) {
                return !empty($item['href']) || !empty($item['label']);
            }));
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
