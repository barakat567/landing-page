<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Hero extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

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
        'video'
    ];

    public $translatable = ['title', 'titleHtml', 'description', 'badge', 'scrollLabel', 'cta_text'];

    protected $casts = [
        'metrics' => 'array'
    ];

    protected $appends = [
        'background_image',
        'image_url',
        'video_url'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
        $this->addMediaCollection('background')->singleFile();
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
