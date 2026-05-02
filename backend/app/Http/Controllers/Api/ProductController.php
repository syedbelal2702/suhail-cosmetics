<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', true)
            ->with(['brand', 'category', 'productLine', 'audience', 'primaryImage']);
        
        // Search by product name, SKU, or description
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Filter by category slug
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Filter by brand slug
        if ($request->has('brand')) {
            $query->whereHas('brand', function($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }
        
        // Filter by brand ID (legacy support)
        if ($request->has('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        
        // Filter by audience
        if ($request->has('audience')) {
            $query->whereHas('audience', function($q) use ($request) {
                $q->where('slug', $request->audience);
            });
        }
        
        // New products
        if ($request->has('new')) {
            $query->where('is_new', true);
        }
        
        // On sale
        if ($request->has('sale')) {
            $query->where('is_on_sale', true);
        }
        
        $products = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }
    
    public function show($id)
    {
        $product = Product::where('status', true)
            ->with(['brand', 'category', 'productLine', 'audience', 'primaryImage', 'images'])
            ->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }
}