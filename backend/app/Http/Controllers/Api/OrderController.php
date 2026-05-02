<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'customer_phone' => 'required',
            'shipping_address' => 'required',
            'city' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
            'items' => 'required|array',
            'subtotal' => 'required|numeric',
            'total' => 'required|numeric'
        ]);
        
        // Check stock availability before creating order
        foreach ($request->items as $item) {
            $product = Product::find($item['id']);
            if (!$product || $product->stock < $item['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for {$product->name}. Available: {$product->stock}"
                ], 400);
            }
        }
        
        // Generate unique order number
        $orderNumber = 'ORD-' . strtoupper(uniqid());
        
        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
            'subtotal' => $request->subtotal,
            'shipping_cost' => $request->shipping_cost ?? 0,
            'total' => $request->total,
            'status' => 'pending',
            'notes' => $request->notes,
            'user_id' => auth()->id()
        ]);
        
        // Create order items and deduct stock
        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_sku' => $item['sku'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['quantity']
            ]);
            
            // Deduct stock
            $product = Product::find($item['id']);
            $product->decrement('stock', $item['quantity']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data' => [
                'order_number' => $orderNumber,
                'order_id' => $order->id
            ]
        ]);
    }
    
    public function userOrders(Request $request)
    {
        $user = $request->user();
        
        $orders = Order::where('customer_email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }
}