<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        return response()->json(Hero::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'titleHtml'=>'nullable|string',
            'title_words'=>'nullable|array',
            'title_words.*'=>'nullable|string|max:255',

            'title_colors'=>'nullable|array',
            'title_colors.*'=>'nullable|string|max:7',

            'description'=>'nullable|string',
            'badge'=>'nullable|string|max:255',
            'metrics'=>'nullable|json',
            'scrollLabel'=>'nullable|string|max:255',

            'image'=>'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'background_image'=>'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'video_file'=>'nullable|mimes:mp4,avi,mov,wmv|max:51200',
            'video_url'=>'nullable|url',

            'cta_text'=>'nullable|string|max:100',
            'cta_link'=>'nullable|string',
            'title_color'=>'nullable|string|max:7',
            'currency1'=>'nullable|string|max:255',
            'currency2'=>'nullable|string|max:255',
            'currency3'=>'nullable|string|max:255'
        ]);

        $hero = Hero::create([]);

        // Generate titleHtml
        if ($request->has('title_words') && $request->has('title_colors')) {
            $words = $request->input('title_words', []);
            $colors = $request->input('title_colors', []);
            $titleHtml = '';

            foreach ($words as $i => $word) {
                if (!empty($word)) {
                    $color = $colors[$i] ?? '#FFFFFF';
                    $titleHtml .= "<span style=\"color: $color\">" . htmlspecialchars($word) . "</span> ";
                }
            }
            $hero->titleHtml = trim($titleHtml);
        }

        // Set other fields
        $hero->fill($request->except(['description_en', 'description_ar', 'title_words', 'title_colors', 'image', 'background_image', 'video_file', 'video_url']));
        $hero->save();

        /** IMAGE */
        if ($request->hasFile('image')) {
            $hero->addMedia($request->file('image'))->toMediaCollection('image');
            $hero->touch(); // Update updated_at to bypass cache
        }

        /** BACKGROUND */
        if ($request->hasFile('background_image')) {
            $hero->addMedia($request->file('background_image'))->toMediaCollection('background');
            $hero->touch(); // Update updated_at to bypass cache
        }

        /** VIDEO */
        if ($request->hasFile('video_file')) {
            $hero->addMedia($request->file('video_file'))->toMediaCollection('video');
            $hero->touch(); // Update updated_at to bypass cache
        } elseif ($request->filled('video_url')) {
            $hero->video = $request->video_url;
            $hero->save();
        }

        return response()->json($hero->load('media'), 201);
    }

    public function show(Hero $hero)
    {
        return response()->json($hero->load('media'));
    }

    public function edit(Hero $hero)
    {
        return view('admin.hero.edit', compact('hero'));
    }

    public function update(Request $request, Hero $hero)
    {
        $request->validate([
            'titleHtml'=>'nullable|string',
            'title_words'=>'nullable|array',
            'title_words.*'=>'nullable|string|max:255',

            'title_colors'=>'nullable|array',
            'title_colors.*'=>'nullable|string|max:7',

            'description'=>'nullable|array',
            'description.ar'=>'nullable|string',
            'description.en'=>'nullable|string',
            'badge'=>'nullable|array',
            'badge.ar'=>'nullable|string|max:255',
            'badge.en'=>'nullable|string|max:255',
            'metrics'=>'nullable|json',
            'scrollLabel'=>'nullable|array',
            'scrollLabel.ar'=>'nullable|string|max:255',
            'scrollLabel.en'=>'nullable|string|max:255',

            'image'=>'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'background_image'=>'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'video_file'=>'nullable|mimes:mp4,avi,mov,wmv|max:51200',
            'video_url'=>'nullable|url',

            'cta_text'=>'nullable|array',
            'cta_text.ar'=>'nullable|string|max:100',
            'cta_text.en'=>'nullable|string|max:100',
            'cta_link'=>'nullable|string',
            'title_color'=>'nullable|string|max:7',
            'currency1'=>'nullable|string|max:255',
            'currency2'=>'nullable|string|max:255',
            'currency3'=>'nullable|string|max:255'
        ]);

        $data = $request->except(['image','background_image','video_file','video_url', 'description', 'badge', 'scrollLabel', 'cta_text']);

        /** Handle Translatable Fields */
        if ($request->has('description')) {
            foreach ($request->input('description', []) as $locale => $value) {
                $hero->setTranslation('description', $locale, $value);
            }
        }
        if ($request->has('badge')) {
            foreach ($request->input('badge', []) as $locale => $value) {
                $hero->setTranslation('badge', $locale, $value);
            }
        }
        if ($request->has('scrollLabel')) {
            foreach ($request->input('scrollLabel', []) as $locale => $value) {
                $hero->setTranslation('scrollLabel', $locale, $value);
            }
        }
        if ($request->has('cta_text')) {
            foreach ($request->input('cta_text', []) as $locale => $value) {
                $hero->setTranslation('cta_text', $locale, $value);
            }
        }

        /** Title HTML Colors */
        if ($request->has('title_words') && $request->has('title_colors')) {
            $words = $request->input('title_words', []);
            $colors = $request->input('title_colors', []);
            $titleHtml = '';

            foreach ($words as $i => $word) {
                if (!empty($word)) {
                    $color = $colors[$i] ?? '#FFFFFF';
                    $titleHtml .= "<span style=\"color: $color\">" . htmlspecialchars($word) . "</span> ";
                }
            }
            $data['titleHtml'] = trim($titleHtml);
        }

        $hero->update($data);
        $hero->save();

        /** IMAGE */
        if ($request->hasFile('image')) {
            $hero->addMedia($request->file('image'))->toMediaCollection('image');
            $hero->touch(); // Update updated_at to bypass cache
        }

        /** BACKGROUND */
        if ($request->hasFile('background_image')) {
            $hero->addMedia($request->file('background_image'))->toMediaCollection('background');
            $hero->touch(); // Update updated_at to bypass cache
        }

        /** VIDEO */
        if ($request->hasFile('video_file')) {
            $hero->addMedia($request->file('video_file'))->toMediaCollection('video');
            $hero->touch(); // Update updated_at to bypass cache
        } elseif ($request->filled('video_url')) {
            $hero->video = $request->video_url;
            $hero->save();
        }

        return redirect()->route('admin.dashboard')->with('success', 'تم تحديث قسم الهيرو بنجاح');
    }

    public function destroy(Hero $hero)
    {
        $hero->clearMediaCollection('image');
        $hero->clearMediaCollection('background');
        $hero->clearMediaCollection('video');

        $hero->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
