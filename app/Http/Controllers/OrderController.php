<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        return view('order.create');
    }

    // Store data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'division' => 'required|string|max:255',
            'shipment_type' => 'required|string|max:255',
            'consignee_name' => 'required|string|max:255',
            'consignee_phone' => 'required|string|max:20',
            'destination_city' => 'required|string|max:255',
            'platform' => 'required|string|max:255',
            'consignee_address' => 'required|string',
            'weight' => 'required|numeric',
            'pieces' => 'required|integer',
            'product_description' => 'required|string|max:255',
            'cod_amount' => 'required|numeric',
            'advance_payment' => 'nullable|numeric',
        ]);
    
        $validated['order_id'] = 'ORD-' . strtoupper(uniqid());
    
        \App\Models\Order::create($validated);
    
        return redirect()->back()->with('success', 'Order created successfully!');
    }
    
}
