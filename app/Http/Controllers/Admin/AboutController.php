<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Studio;

class AboutController extends Controller
{
    public function index()
    {
        $studio = Studio::first() ?? Studio::create([]);
        return view('admin.studio.index', compact('studio'));
    }

    public function update(Request $request)
    {
        $studio = Studio::first() ?? new Studio();

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('studio', 'public');
        }

        $studio->fill($data)->save();

        return redirect()->back()->with('success', 'Studio section updated successfully');
    }
}
