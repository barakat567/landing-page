<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{

    protected $fillable = ['title','body','imageWide','imageTall','cta_link','cta_text','background_image'];
}

