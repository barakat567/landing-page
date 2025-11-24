<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Studio extends Model
{
    use HasTranslations;

    protected $fillable = ['title','body','imageWide','imageTall','cta_link','cta_text','background_image','images'];

    public $translatable = ['title', 'body', 'cta_text'];
}

