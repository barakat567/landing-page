<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trusted extends Model
{
    use HasFactory;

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
}
