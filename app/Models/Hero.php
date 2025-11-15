<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    protected $fillable = ['title','titleHtml','description','badge','metrics','scrollLabel','image','background_image','cta_text','cta_link','title_color','currency1','currency2','currency3','video'];

    protected $casts = [
        'metrics' => 'array'
    ];
}
