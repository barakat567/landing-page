<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index()
    {
        return response()->json(Hero::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'nullable|string|max:255',
            'titleHtml'=>'nullable|string',
            'description'=>'nullable|string',
            'badge'=>'nullable|string|max:255',
            'metrics'=>'nullable|json',
            'scrollLabel'=>'nullable|string|max:255',
            'image'=>'nullable|image|max:4096',
            'background_image'=>'nullable|image|max:4096',
            'video'=>'nullable|mimes:mp4,avi,mov,wmv|max:51200',
            'cta_text'=>'nullable|string|max:100',
            'cta_link'=>'nullable|string',
            'title_color'=>'nullable|string|max:7',
            'currency1'=>'nullable|string|max:255',
            'currency2'=>'nullable|string|max:255',
            'currency3'=>'nullable|string|max:255'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('heroes','public');
        }
        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('heroes','public');
        }
        if ($request->hasFile('video_file')) {
            $data['video'] = $request->file('video_file')->store('heroes','public');
        } elseif ($request->has('video_url') && !empty($request->video_url)) {
            $data['video'] = $request->video_url;
        }

        $hero = Hero::create($data);
        return response()->json($hero,201);
    }

    public function show(Hero $hero)
    {
        return response()->json($hero);
    }

    public function update(Request $request, Hero $hero)
    {
        $request->validate([
            'title'=>'nullable|string|max:255',
            'titleHtml'=>'nullable|string',
            'title_words'=>'nullable|array',
            'title_words.*'=>'nullable|string|max:255',
            'title_colors'=>'nullable|array',
            'title_colors.*'=>'nullable|string|max:7',
            'description'=>'nullable|string',
            'badge'=>'nullable|string|max:255',
            'metrics'=>'nullable|json',
            'scrollLabel'=>'nullable|string|max:255',
            'image'=>'nullable',
            'background_image'=>'nullable',
            'video'=>'nullable',
            'cta_text'=>'nullable|string|max:100',
            'cta_link'=>'nullable|string',
            'title_color'=>'nullable|string|max:7',
            'currency1'=>'nullable|string|max:255',
            'currency2'=>'nullable|string|max:255',
            'currency3'=>'nullable|string|max:255'
        ]);

        if ($request->hasFile('image')) {
            $request->validate([
                'image'=>'image|max:4096',
            ]);
        }
        if ($request->hasFile('background_image')) {
            $request->validate([
                'background_image'=>'image|max:4096',
            ]);
        }
        if ($request->hasFile('video_file')) {
            $request->validate([
                'video_file'=>'mimes:mp4,avi,mov,wmv|max:51200', // 50MB max for videos
            ]);
        }
        if ($request->has('video_url') && !empty($request->video_url)) {
            $request->validate([
                'video_url'=>'url',
            ]);
        }

        $data = $request->all();

        if ($request->has('title_words') && $request->has('title_colors')) {
            $words = $request->input('title_words', []);
            $colors = $request->input('title_colors', []);
            $titleHtml = '';

            foreach ($words as $index => $word) {
                if (!empty($word)) {
                    $color = $colors[$index] ?? '#FFFFFF';
                    $titleHtml .= '<span style="color: ' . $color . '">' . htmlspecialchars($word) . '</span> ';
                }
            }

            $data['titleHtml'] = trim($titleHtml);
        }

        if ($request->hasFile('image')) {
            if ($hero->image) Storage::disk('public')->delete($hero->image);
            $data['image'] = $request->file('image')->store('heroes','public');
        }
        if ($request->hasFile('background_image')) {
            if ($hero->background_image) Storage::disk('public')->delete($hero->background_image);
            $data['background_image'] = $request->file('background_image')->store('heroes','public');
        }
        if ($request->hasFile('video_file')) {
            if ($hero->video && !str_starts_with($hero->video, 'http')) {
                Storage::disk('public')->delete($hero->video);
            }
            $data['video'] = $request->file('video_file')->store('heroes','public');
        } elseif ($request->has('video_url') && !empty($request->video_url)) {
            if ($hero->video && !str_starts_with($hero->video, 'http')) {
                Storage::disk('public')->delete($hero->video);
            }
            $data['video'] = $request->video_url;
        }

        $hero->update($data);

        if (request()->expectsJson()) {
            return response()->json($hero);
        } else {
            return redirect()->back()->with('success', 'تم تحديث قسم الهيرو بنجاح!');
        }
    }

    public function destroy(Hero $hero)
    {
        if ($hero->image) Storage::disk('public')->delete($hero->image);
        if ($hero->background_image) Storage::disk('public')->delete($hero->background_image);
        if ($hero->video) Storage::disk('public')->delete($hero->video);
        $hero->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
