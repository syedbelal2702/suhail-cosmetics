<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLine extends Model
{
    protected $fillable = ['name', 'slug', 'brand_id', 'status'];
    
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}