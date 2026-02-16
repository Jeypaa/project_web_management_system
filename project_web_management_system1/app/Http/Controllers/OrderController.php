<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\Table;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $tables = Table::where('status', 'available')->get();
        $menuItems = MenuItem::where('is_available', true)->get();
        return view('orders.create', compact('tables', 'menuItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'menu_items' => 'required|array',
            'menu_items.*.id' => 'required|exists:menu_items,id',
            'menu_items.*.quantity' => 'required|integer|min:1',
        ]);

        // Check if table is available
        $table = Table::findOrFail($request->table_id);
        if ($table->status !== 'available') {
            return redirect()->back()->with('error', 'Selected table is not available.');
        }

        // Create order
        $order = new Order();
        $order->table_id = $request->table_id;
        $order->customer_id = auth()->check() ? auth()->user()->id : null;
        $order->status = 'pending';
        $order->payment_status = 'pending';
        $order->total_amount = 0;
        $order->save();

        // Add order items
        $totalAmount = 0;
        foreach ($request->menu_items as $item) {
            $menuItem = MenuItem::findOrFail($item['id']);

            // Check if item is in stock
            if ($menuItem->stock_quantity < $item['quantity']) {
                $order->delete();
                return redirect()->back()->with('error', "Not enough stock for {$menuItem->name}.");
            }

            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->menu_item_id = $item['id'];
            $orderItem->quantity = $item['quantity'];
            $orderItem->price = $menuItem->price;
            $orderItem->save();

            $totalAmount += $menuItem->price * $item['quantity'];

            // Update stock
            $menuItem->stock_quantity -= $item['quantity'];
            $menuItem->save();
        }

        // Update total amount
        $order->total_amount = $totalAmount;
        $order->save();

        // Update table status
        $table->status = 'reserved';
        $table->save();

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show($id)
    {
        $order = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $tables = Table::all();
        $menuItems = MenuItem::where('is_available', true)->get();
        return view('orders.edit', compact('order', 'tables', 'menuItems'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'status' => 'required|in:pending,confirmed,preparing,ready,completed',
            'payment_status' => 'required|in:pending,paid,unpaid',
        ]);

        $order->update($request->only(['table_id', 'status', 'payment_status']));

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    public function waiterIndex()
    {
        return view('waiter.index');
    }

    public function getOrders()
    {
        $orders = Order::with('items')->get();
        return response()->json($orders);
    }

    public function markCompleted($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'completed';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as completed!');
}
}