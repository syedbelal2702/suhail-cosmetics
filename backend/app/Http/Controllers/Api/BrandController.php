<?php

namespace App\Http\Controllers\Api;

use App\Models\Brand;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::where('status', true)->get();
        
        return response()->json([
            'success' => true,
            'data' => $brands
        ]);
    }
}