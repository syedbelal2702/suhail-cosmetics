<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            
            // Log the request for debugging
            \Log::info('Creating payment intent', ['amount' => $request->amount]);
            
            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount * 100, // Convert to cents
                'currency' => 'eur',
                'metadata' => [
                    'order_data' => json_encode($request->order_data)
                ]
            ]);
            
            return response()->json([
                'clientSecret' => $paymentIntent->client_secret
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Stripe Error: ' . $e->getMessage());
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function confirmPayment(Request $request)
    {
        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            
            $paymentIntent = PaymentIntent::retrieve($request->payment_intent_id);
            
            if ($paymentIntent->status === 'succeeded') {
                // Get order data from metadata
                $orderData = json_decode($paymentIntent->metadata->order_data, true);
                
                // Check stock before creating order
                foreach ($orderData['items'] as $item) {
                    $product = Product::find($item['id']);
                    if (!$product || $product->stock < $item['quantity']) {
                        return response()->json([
                            'success' => false,
                            'message' => "Insufficient stock for {$product->name}. Available: {$product->stock}"
                        ], 400);
                    }
                }
                
                // Create order
                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(uniqid()),
                    'customer_name' => $orderData['customer_name'],
                    'customer_email' => $orderData['customer_email'],
                    'customer_phone' => $orderData['customer_phone'],
                    'shipping_address' => $orderData['shipping_address'],
                    'city' => $orderData['city'],
                    'postal_code' => $orderData['postal_code'],
                    'country' => $orderData['country'],
                    'subtotal' => $orderData['subtotal'],
                    'shipping_cost' => 0,
                    'total' => $orderData['total'],
                    'status' => 'processing',
                    'notes' => $orderData['notes'] ?? null,
                    'user_id' => null,
                    'payment_intent_id' => $paymentIntent->id,
                    'payment_status' => 'paid'
                ]);
                
                // Create order items and deduct stock
                foreach ($orderData['items'] as $item) {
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
                    'order_number' => $order->order_number
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Payment failed'
            ], 400);
            
        } catch (\Exception $e) {
            \Log::error('Confirm Payment Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}