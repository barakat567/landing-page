<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hero;
use App\Models\Studio;
use App\Models\Service;
use App\Models\Trusted;
use App\Models\Contact;
use App\Models\Client;
use App\Models\Footer;
use App\Models\ContactSubmission;

class LandingController extends Controller
{
    public function index()
    {
        // جلب البيانات من قاعدة البيانات
        $hero = Hero::first();
        $studio = Studio::first();
        $services = Service::all();
        $trusted = Trusted::first();
        $contact = Contact::first();
        $clients = Client::all();
        $footer = Footer::first();

        // إرسالها إلى واجهة الفرونت
        return view('landing.index', compact('hero', 'studio', 'services', 'trusted', 'contact', 'clients', 'footer'));
    }

    public function services()
    {
        $services = Service::all();
        return view('services', compact('services'));
    }

    public function contact(Request $request)
    {
        \Log::info('Contact form submitted', $request->all());

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'message' => 'required|string',
            ]);

            ContactSubmission::create($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.'
                ]);
            }

            return back()->with('success', 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'يرجى تصحيح الأخطاء التالية:',
                    'errors' => $e->errors()
                ], 422);
            }

            throw $e;
        }
    }
}
