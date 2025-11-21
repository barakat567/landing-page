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
        $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'imageWide' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'imageTall' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'cta_link' => 'nullable|string',
            'cta_text' => 'nullable|string',
        ]);

        $studio = Studio::create($request->only(['title', 'body', 'cta_link', 'cta_text']));

        if ($request->hasFile('imageWide')) {
            $studio->addMedia($request->file('imageWide'))->toMediaCollection('imageWide');
        }
        if ($request->hasFile('imageTall')) {
            $studio->addMedia($request->file('imageTall'))->toMediaCollection('imageTall');
        }

        return response()->json($studio->load('media'), 201);
    }

    public function show(Studio $studio)
    {
        return response()->json($studio);
    }

    public function update(Request $request, Studio $studio)
    {
        $request->validate([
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

        $studio->update($request->only(['title', 'body', 'cta_link', 'cta_text']));

        if ($request->hasFile('imageWide')) {
            $studio->addMedia($request->file('imageWide'))->toMediaCollection('imageWide');
        }
        if ($request->hasFile('imageTall')) {
            $studio->addMedia($request->file('imageTall'))->toMediaCollection('imageTall');
        }

        if (request()->expectsJson()) {
            return response()->json($studio->load('media'));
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
