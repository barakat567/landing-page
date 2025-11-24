<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(Service::with('media')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'slug' => 'required|string|max:255|unique:services',
        ]);

        $service = Service::create($request->only(['slug']));

        // Handle Translatable Fields - support both array and string formats
        if ($request->has('title')) {
            $titleData = $request->input('title');
            if (is_array($titleData)) {
                // Array format (translations)
                foreach ($titleData as $locale => $value) {
                    $service->setTranslation('title', $locale, $value);
                }
            } else {
                // String format (backward compatibility)
                $service->setTranslation('title', 'en', $titleData);
            }
        }

        if ($request->has('description')) {
            $descriptionData = $request->input('description');
            if (is_array($descriptionData)) {
                // Array format (translations)
                foreach ($descriptionData as $locale => $value) {
                    $service->setTranslation('description', $locale, $value);
                }
            } else {
                // String format (backward compatibility)
                $service->setTranslation('description', 'en', $descriptionData);
            }
        }

        $service->save();

        if ($request->hasFile('image')) {
            $service->addMedia($request->file('image'))->toMediaCollection('image');
        }

       
        if (request()->expectsJson()) {
            return response()->json($service->load('media'));
        } else {
            return redirect()->back()->with('success', 'تم إضافة الخدمة بنجاح!');
        }
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'slug' => 'required|string|max:255',
        ]);

        $data = $request->except(['image', 'title', 'description']);

        // Handle Translatable Fields - support both array and string formats
        if ($request->has('title')) {
            $titleData = $request->input('title');
            if (is_array($titleData)) {
                // Array format (translations)
                foreach ($titleData as $locale => $value) {
                    $service->setTranslation('title', $locale, $value);
                }
            } else {
                // String format (backward compatibility)
                $service->setTranslation('title', 'en', $titleData);
            }
        }

        if ($request->has('description')) {
            $descriptionData = $request->input('description');
            if (is_array($descriptionData)) {
                // Array format (translations)
                foreach ($descriptionData as $locale => $value) {
                    $service->setTranslation('description', $locale, $value);
                }
            } else {
                // String format (backward compatibility)
                $service->setTranslation('description', 'en', $descriptionData);
            }
        }

        $service->update($data);
        $service->save();

        if ($request->hasFile('image')) {
            $service->addMedia($request->file('image'))->toMediaCollection('image');
        }

        return response()->json($service->load('media'));
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        return response()->json(['message' => 'Service deleted']);
    }
}
