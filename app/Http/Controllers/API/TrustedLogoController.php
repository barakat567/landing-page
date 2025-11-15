<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrustedLogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrustedLogoController extends Controller
{
    public function index()
    {
        return response()->json(TrustedLogo::with('trusted')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'trusted_id' => 'required|exists:trusteds,id',
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'nullable|string|max:255',
        ]);

        $data['logo'] = $request->file('logo')->store('trusted/logos', 'public');
        $logo = TrustedLogo::create($data);

        return response()->json($logo, 201);
    }

    public function destroy(TrustedLogo $trustedLogo)
    {
        Storage::disk('public')->delete($trustedLogo->logo);
        $trustedLogo->delete();

        return response()->json(['message' => 'Logo deleted']);
    }
}
