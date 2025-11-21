<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trusted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrustedController extends Controller
{
    public function index()
    {
        return response()->json(Trusted::with('logos')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logos' => 'nullable|array',
            'logos.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $trusted = Trusted::create($request->only(['title', 'description']));

        $logos = [];
        if ($request->hasFile('logos')) {
            foreach ($request->file('logos') as $logo) {
                $trusted->addMedia($logo)->toMediaCollection('logos');
            }
        }

        return response()->json($trusted->load('media'), 201);
    }

    public function update(Request $request, Trusted $trusted)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logos_order' => 'nullable|array',
        ]);

        $trusted->update($request->only(['title', 'description', 'logos_order']));

        if (request()->expectsJson()) {
            return response()->json($trusted->load('media'));
        } else {
            return redirect()->back()->with('success', 'تم تحديث قسم الشركات الموثوقة بنجاح!');
        }
    }

    public function destroy(Trusted $trusted)
    {
        if ($trusted->banner_image) {
            Storage::disk('public')->delete($trusted->banner_image);
        }
        $trusted->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
