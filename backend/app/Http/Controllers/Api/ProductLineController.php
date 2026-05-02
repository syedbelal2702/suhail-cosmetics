<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductLine;
use Illuminate\Http\Request;

class ProductLineController extends Controller
{
    public function index()
    {
        $productLines = ProductLine::withCount('products')->get();
        
        return response()->json([
            'success' => true,
            'data' => $productLines
        ]);
    }
}