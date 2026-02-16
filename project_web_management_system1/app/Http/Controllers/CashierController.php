<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class CashierController extends Controller
{
    public function dashboard()
    {
        return view('cashier.dashboard');
    }

    public function orders()
    {
        $orders = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('cashier.orders', compact('orders'));
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'payment_status' => 'required|in:pending,paid,unpaid',
        ]);
        
        $order->payment_status = $request->payment_status;
        $order->save();
        
        return redirect()->route('cashier.orders')->with('success', 'Payment status updated successfully.');
    }

    public function viewOrder($id)
    {
        $order = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->findOrFail($id);
            
        return view('cashier.view-order', compact('order'));
    }
}