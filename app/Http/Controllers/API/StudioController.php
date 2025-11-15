<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudioController extends Controller
{
    public function index()
    {
        return response()->json(Studio::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'imageWide' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'imageTall' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'cta_link' => 'nullable|string',
            'cta_text' => 'nullable|string',
        ]);

        if ($request->hasFile('imageWide')) {
            $data['imageWide'] = $request->file('imageWide')->store('studio', 'public');
        }
        if ($request->hasFile('imageTall')) {
            $data['imageTall'] = $request->file('imageTall')->store('studio', 'public');
        }

        $studio = Studio::create($data);
        return response()->json($studio, 201);
    }

    public function show(Studio $studio)
    {
        return response()->json($studio);
    }

    public function update(Request $request, Studio $studio)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'imageWide' => 'nullable',
            'imageTall' => 'nullable',
            'cta_link' => 'nullable|string',
            'cta_text' => 'nullable|string',
        ]);

        // Validate images only if files are uploaded
        if ($request->hasFile('imageWide')) {
            $request->validate([
                'imageWide' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            ]);
        }
        if ($request->hasFile('imageTall')) {
            $request->validate([
                'imageTall' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            ]);
        }

        $data = $validated;

        if ($request->hasFile('imageWide')) {
            if ($studio->imageWide) {
                Storage::disk('public')->delete($studio->imageWide);
            }
            $data['imageWide'] = $request->file('imageWide')->store('studio', 'public');
        }
        if ($request->hasFile('imageTall')) {
            if ($studio->imageTall) {
                Storage::disk('public')->delete($studio->imageTall);
            }
            $data['imageTall'] = $request->file('imageTall')->store('studio', 'public');
        }

        $studio->update($data);

        if (request()->expectsJson()) {
            return response()->json($studio);
        } else {
            return redirect()->back()->with('success', 'تم تحديث قسم الاستوديو بنجاح!');
        }
    }

    public function destroy(Studio $studio)
    {
        if ($studio->imageWide) {
            Storage::disk('public')->delete($studio->imageWide);
        }
        if ($studio->imageTall) {
            Storage::disk('public')->delete($studio->imageTall);
        }
        $studio->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
