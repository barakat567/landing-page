<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Trusted extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'title',
        'description',
        'logos', // JSON array of logo objects
        'logos_order', // JSON array of logo order
    ];

    protected $casts = [
        'logos' => 'array',
        'logos_order' => 'array'
    ];

    public $translatable = ['title', 'description'];
}
