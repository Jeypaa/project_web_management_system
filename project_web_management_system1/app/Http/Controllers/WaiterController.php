<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class WaiterController extends Controller
{
    
    public function dashboard()
    {
        return view('waiter.dashboard');
    }

    public function orders()
    {
        $items = \App\Models\OrderItem::with(['order.table', 'menu'])
                    ->orderBy('id', 'DESC')
                    ->get();

        return view('waiter.orders', compact('items'));
    }


    public function getOrders()
    {
        $orders = Order::with(['items.menuItem', 'table'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json($orders);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated!');
    }

    public function markCompleted($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'Completed';
        $order->save();
        
        return redirect()->route('waiter.orders')
                         ->with('success', 'Order marked as completed!');
    }

    public function updateItemStatus(Request $request, $id)
    {
        $item = \App\Models\OrderItem::findOrFail($id);
        $item->status = 'completed';
        $item->save();

        return redirect()->back()->with('success', 'Item delivered!');
    }
}
