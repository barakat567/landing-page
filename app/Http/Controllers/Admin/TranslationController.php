<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function index()
    {
        $locales = ['en', 'ar'];
        $groups = ['landing'];

        $translations = Translation::whereIn('group', $groups)
            ->orderBy('key')
            ->get()
            ->groupBy(['group', 'key']);

        return view('admin.translations.index', compact('translations', 'locales', 'groups'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'translations' => 'required|array',
        ]);

        foreach ($request->translations as $group => $keys) {
            foreach ($keys as $key => $locales) {
                foreach ($locales as $locale => $value) {
                    Translation::updateOrCreate(
                        ['key' => $key, 'locale' => $locale, 'group' => $group],
                        ['value' => $value]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Translations updated successfully!');
    }
}
