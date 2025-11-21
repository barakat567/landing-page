<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Hero extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'titleHtml',
        'description',
        'badge',
        'metrics',
        'scrollLabel',
        'cta_text',
        'cta_link',
        'title_color',
        'currency1',
        'currency2',
        'currency3',
        'video'   // لو كان رابط URL فقط
    ];

    protected $casts = [
        'metrics' => 'array'
    ];

    protected $appends = ['background_image', 'image_url', 'video_url'];

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        // الصورة الرئيسية
        $this->addMediaCollection('image')->singleFile();

        // الخلفية
        $this->addMediaCollection('background')->singleFile();

        // الفيديو (ملف)
        $this->addMediaCollection('video')->singleFile();
    }

    public function getBackgroundImageAttribute()
    {
        $media = $this->getFirstMedia('background');
        return $media ? $media->getFullUrl() : null;
    }

    public function getImageUrlAttribute()
    {
        $media = $this->getFirstMedia('image');
        return $media ? $media->getFullUrl() : null;
    }

    public function getVideoUrlAttribute()
    {
        $media = $this->getFirstMedia('video');
        return $media ? $media->getFullUrl() : null;
    }
}
