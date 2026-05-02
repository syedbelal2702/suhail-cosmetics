<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'Suhail Cosmetics'),
            'store_email' => Setting::get('store_email', 'info@suhailcosmetics.com'),
            'store_phone' => Setting::get('store_phone', '+31(0) 23 554 23 23'),
            'store_address' => Setting::get('store_address', 'Willem Brocadesdreef 2, 2132 PV Hoofddorp, The Netherlands'),
            'store_logo' => Setting::get('store_logo', null),
        ];
        
        return view('admin.settings.index', compact('settings'));
    }
    
    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|email',
            'store_phone' => 'nullable|string',
            'store_address' => 'nullable|string',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        // Handle logo upload
        if ($request->hasFile('store_logo')) {
            $logo = $request->file('store_logo');
            $logoName = 'logo.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/settings'), $logoName);
            Setting::set('store_logo', 'uploads/settings/' . $logoName);
        }
        
        // Save other settings
        Setting::set('store_name', $request->store_name);
        Setting::set('store_email', $request->store_email);
        Setting::set('store_phone', $request->store_phone);
        Setting::set('store_address', $request->store_address);
        
        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully');
    }
}