<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'customer_name', 'customer_email', 'customer_phone',
        'shipping_address', 'city', 'postal_code', 'country', 'subtotal',
        'shipping_cost', 'total', 'status', 'notes'
    ];
    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}