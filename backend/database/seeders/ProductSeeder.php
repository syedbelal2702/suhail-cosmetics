<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductLine;
use App\Models\Audience;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing IDs
        $brandAsIAm = Brand::firstOrCreate(['name' => 'As I Am'], ['slug' => 'as-i-am']);
        $categoryHairCare = Category::where('name', 'Hair Care')->first();
        $productLineOriginal = ProductLine::firstOrCreate(['name' => 'Original'], ['slug' => 'original', 'brand_id' => $brandAsIAm->id]);
        $audienceUnisex = Audience::firstOrCreate(['name' => 'Unisex'], ['slug' => 'unisex']);

        // Sample product
        Product::create([
            'name' => 'As I Am Coconut CoWash',
            'slug' => 'as-i-am-coconut-cowash',
            'sku' => 'AIA501544',
            'ean' => '858380060011',
            'min_order_quantity' => 3,
            'price' => 12.99,
            'sale_price' => null,
            'description' => 'Gentle cleansing conditioner for all hair types',
            'more_information' => 'Perfect for curly and natural hair',
            'brand_id' => $brandAsIAm->id,
            'product_line_id' => $productLineOriginal->id,
            'category_id' => $categoryHairCare->id,
            'audience_id' => $audienceUnisex->id,
            'is_featured' => true,
            'is_new' => true,
            'is_on_sale' => false,
            'status' => true,
            'stock' => 100
        ]);
    }
}