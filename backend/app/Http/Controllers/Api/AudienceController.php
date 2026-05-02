<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audience;
use Illuminate\Http\Request;

class AudienceController extends Controller
{
    public function index()
    {
        $audiences = Audience::withCount('products')->get();
        
        return response()->json([
            'success' => true,
            'data' => $audiences
        ]);
    }
}