<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Footer extends Model
{
    use HasTranslations;

    protected $fillable = ['logo','description','contactInfo','socialLinks','navLinks','copyright','payments'];


    protected $casts = [
        'contactInfo' => 'array',
        'socialLinks' => 'array',
        'navLinks' => 'array'
    ];

    public $translatable = ['description', 'copyright'];
}
