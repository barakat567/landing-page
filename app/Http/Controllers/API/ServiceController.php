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
        return response()->json(Service::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image',
            'slug' => 'required|string|max:255|unique:services',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service = Service::create($data);
        return response()->json($service);
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'selected_image' => 'nullable|string',
            'slug' => 'required|string|max:255',
        ]);

        if ($request->has('selected_image')) {
            // استخدام الصورة المختارة من مجلد slider
            $data['image'] = 'slider/' . $request->selected_image;
        }

        $service->update($data);

        // إذا كان الطلب من web form، أعد توجيه
        if (request()->expectsJson()) {
            return response()->json($service);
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
