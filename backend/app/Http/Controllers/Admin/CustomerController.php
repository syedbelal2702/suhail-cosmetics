<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer');
        
        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $isActive = $request->status == 'active';
            $query->where('is_active', $isActive);
        }
        
        $customers = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get counts for stats
        $totalCustomers = User::where('role', 'customer')->count();
        $activeCustomers = User::where('role', 'customer')->where('is_active', true)->count();
        $inactiveCustomers = User::where('role', 'customer')->where('is_active', false)->count();
        
        return view('admin.customers.index', compact('customers', 'totalCustomers', 'activeCustomers', 'inactiveCustomers'));
    }
    
    public function show($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $orders = Order::where('customer_email', $customer->email)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.customers.show', compact('customer', 'orders'));
    }
    
    public function edit($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }
    
    public function update(Request $request, $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'country' => 'nullable|string',
        ]);
        
        $customer->update($validated);
        
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully');
    }
    
    public function toggleStatus($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->is_active = !$customer->is_active;
        $customer->save();
        
        $status = $customer->is_active ? 'enabled' : 'disabled';
        return redirect()->back()->with('success', "Customer account {$status} successfully");
    }
    
    public function destroy($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        // Check if customer has orders
        $orderCount = Order::where('customer_email', $customer->email)->count();
        
        if ($orderCount > 0) {
            return redirect()->route('admin.customers.index')->with('error', 'Cannot delete customer with orders');
        }
        
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully');
    }
    
    public function sendEmail(Request $request, $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);
        
        // Here you would implement actual email sending
        // For now, we'll just log it
        \Log::info("Email sent to {$customer->email}: {$request->subject}");
        
        return redirect()->back()->with('success', 'Email sent successfully');
    }
}