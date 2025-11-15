<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        return response()->json([
            'headline' => 'أهلاً بك في موقعنا',
            'description' => 'هذا النص يتم التحكم فيه من لوحة التحكم Laravel'
        ]);
    }
}
