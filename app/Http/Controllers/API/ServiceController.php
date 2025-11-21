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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'slug' => 'required|string|max:255|unique:services',
        ]);

        $service = Service::create($request->only(['title', 'description', 'slug']));

        if ($request->hasFile('image')) {
            $service->addMedia($request->file('image'))->toMediaCollection('image');
        }

        return response()->json($service->load('media'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'slug' => 'required|string|max:255',
        ]);

        $service->update($request->only(['title', 'description', 'slug']));

        if ($request->hasFile('image')) {
            $service->addMedia($request->file('image'))->toMediaCollection('image');
        }

        // إذا كان الطلب من web form، أعد توجيه
        if (request()->expectsJson()) {
            return response()->json($service->load('media'));
        } else {
            return redirect()->back()->with('success', 'تم تحديث الخدمة بنجاح!');
        }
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
