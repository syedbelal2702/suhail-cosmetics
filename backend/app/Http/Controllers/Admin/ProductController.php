<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductLine;
use App\Models\Audience;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['brand', 'category'])->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();
        $productLines = ProductLine::all();
        $audiences = Audience::all();
        return view('admin.products.create', compact('brands', 'categories', 'productLines', 'audiences'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'sku' => 'required|unique:products',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // Handle Brand
    if ($request->brand_id == 'new' && $request->new_brand) {
        $slug = Str::slug($request->new_brand);
        $existingBrand = Brand::where('slug', $slug)->first();
        
        if ($existingBrand) {
            $brand = $existingBrand;
        } else {
            $brand = Brand::create([
                'name' => $request->new_brand,
                'slug' => $slug
            ]);
        }
        $request->merge(['brand_id' => $brand->id]);
    }

    // Handle Product Line
    if ($request->product_line_id == 'new' && $request->new_product_line) {
        $slug = Str::slug($request->new_product_line);
        $existingProductLine = ProductLine::where('slug', $slug)->first();
        
        if ($existingProductLine) {
            $productLine = $existingProductLine;
        } else {
            $productLine = ProductLine::create([
                'name' => $request->new_product_line,
                'slug' => $slug,
                'brand_id' => $request->brand_id
            ]);
        }
        $request->merge(['product_line_id' => $productLine->id]);
    }

    // Handle Category
    if ($request->category_id == 'new' && $request->new_category) {
        $slug = Str::slug($request->new_category);
        $existingCategory = Category::where('slug', $slug)->first();
        
        if ($existingCategory) {
            $category = $existingCategory;
        } else {
            $category = Category::create([
                'name' => $request->new_category,
                'slug' => $slug,
                'order' => Category::count() + 1
            ]);
        }
        $request->merge(['category_id' => $category->id]);
    }

    // Handle Audience
    if ($request->audience_id == 'new' && $request->new_audience) {
        $slug = Str::slug($request->new_audience);
        $existingAudience = Audience::where('slug', $slug)->first();
        
        if ($existingAudience) {
            $audience = $existingAudience;
        } else {
            $audience = Audience::create([
                'name' => $request->new_audience,
                'slug' => $slug
            ]);
        }
        $request->merge(['audience_id' => $audience->id]);
    }

    // Create Product with slug
    $productData = $request->except(['_token', 'new_brand', 'new_product_line', 'new_category', 'new_audience', 'image']);
    $productData['slug'] = Str::slug($request->name . '-' . uniqid());

    $product = Product::create($productData);

    // Handle Image Upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $product->id . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/products'), $imageName);
        
        \App\Models\ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'uploads/products/' . $imageName,
            'is_primary' => true,
            'order' => 0
        ]);
    }

    return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
}

    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $brands = Brand::all();
        $categories = Category::all();
        $productLines = ProductLine::all();
        $audiences = Audience::all();
        return view('admin.products.edit', compact('product', 'brands', 'categories', 'productLines', 'audiences'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required',
            'sku' => 'required|unique:products,sku,' . $id,
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle Brand
        if ($request->brand_id == 'new' && $request->new_brand) {
            $slug = Str::slug($request->new_brand);
            $existingBrand = Brand::where('slug', $slug)->first();
            
            if ($existingBrand) {
                $brand = $existingBrand;
            } else {
                $brand = Brand::create([
                    'name' => $request->new_brand,
                    'slug' => $slug
                ]);
            }
            $request->merge(['brand_id' => $brand->id]);
        }

        // Handle Product Line
        if ($request->product_line_id == 'new' && $request->new_product_line) {
            $slug = Str::slug($request->new_product_line);
            $existingProductLine = ProductLine::where('slug', $slug)->first();
            
            if ($existingProductLine) {
                $productLine = $existingProductLine;
            } else {
                $productLine = ProductLine::create([
                    'name' => $request->new_product_line,
                    'slug' => $slug,
                    'brand_id' => $request->brand_id
                ]);
            }
            $request->merge(['product_line_id' => $productLine->id]);
        }

        // Handle Category
        if ($request->category_id == 'new' && $request->new_category) {
            $slug = Str::slug($request->new_category);
            $existingCategory = Category::where('slug', $slug)->first();
            
            if ($existingCategory) {
                $category = $existingCategory;
            } else {
                $category = Category::create([
                    'name' => $request->new_category,
                    'slug' => $slug,
                    'order' => Category::count() + 1
                ]);
            }
            $request->merge(['category_id' => $category->id]);
        }

        // Handle Audience
        if ($request->audience_id == 'new' && $request->new_audience) {
            $slug = Str::slug($request->new_audience);
            $existingAudience = Audience::where('slug', $slug)->first();
            
            if ($existingAudience) {
                $audience = $existingAudience;
            } else {
                $audience = Audience::create([
                    'name' => $request->new_audience,
                    'slug' => $slug
                ]);
            }
            $request->merge(['audience_id' => $audience->id]);
        }

        // Update Product
        $product->update($request->except(['_token', '_method', 'new_brand', 'new_product_line', 'new_category', 'new_audience', 'image']));

        // Handle Image Upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->primaryImage) {
                $oldImagePath = public_path($product->primaryImage->image_path);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
                $product->primaryImage->delete();
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $product->id . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'uploads/products/' . $imageName,
                'is_primary' => true,
                'order' => 0
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete associated images
        foreach ($product->images as $image) {
            $imagePath = public_path($image->image_path);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}