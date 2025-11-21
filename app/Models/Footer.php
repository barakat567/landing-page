<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{

    protected $fillable = ['logo','description','contactInfo','socialLinks','navLinks','copyright'];
    protected $casts = [
        'contactInfo' => 'array',
        'socialLinks' => 'array',
        'navLinks' => 'array'
    ];
}
