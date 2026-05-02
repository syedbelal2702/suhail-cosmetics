<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)
            ->orderBy('order')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}