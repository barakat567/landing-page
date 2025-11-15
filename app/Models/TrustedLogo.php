<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrustedLogo extends Model
{
    use HasFactory;

    protected $fillable = [
        'trusted_id',
        'logo',
        'name',
    ];

    public function trusted()
    {
        return $this->belongsTo(Trusted::class);
    }
}
