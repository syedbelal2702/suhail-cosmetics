<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'sku', 'ean', 'min_order_quantity', 'price', 'sale_price',
        'description', 'more_information', 'brand_id', 'product_line_id',
        'category_id', 'audience_id', 'is_featured', 'is_new', 'is_on_sale',
        'status', 'stock'
    ];
    
    // Check if product is in stock
    public function isInStock()
    {
        return $this->stock > 0;
    }
    
    // Check if product has low stock (less than 10)
    public function isLowStock()
    {
        return $this->stock > 0 && $this->stock <= 10;
    }
    
    // Get stock status label
    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'out_of_stock';
        } elseif ($this->stock <= 10) {
            return 'low_stock';
        } elseif ($this->stock <= 30) {
            return 'limited';
        }
        return 'in_stock';
    }
    
    // Get stock badge class
    public function getStockBadgeClassAttribute()
    {
        if ($this->stock <= 0) {
            return 'stock-out';
        } elseif ($this->stock <= 10) {
            return 'stock-low';
        } elseif ($this->stock <= 30) {
            return 'stock-medium';
        }
        return 'stock-high';
    }
    
    // Get human readable stock status
    public function getStockStatusTextAttribute()
    {
        if ($this->stock <= 0) {
            return 'Out of Stock';
        } elseif ($this->stock <= 10) {
            return 'Low Stock';
        } elseif ($this->stock <= 30) {
            return 'Limited Stock';
        }
        return 'In Stock';
    }
    
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function productLine()
    {
        return $this->belongsTo(ProductLine::class);
    }
    
    public function audience()
    {
        return $this->belongsTo(Audience::class);
    }
    
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }
}