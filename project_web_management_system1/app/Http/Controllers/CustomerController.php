<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Table;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;

class CustomerController extends Controller
{
    public function index()
    {
        $categories = Category::with(['menuItems' => function($query) {
            $query->where('is_available', true);
        }])->get();
        
        $tables = Table::where('status', 'available')->get();
        
        return view('customer.index', compact('categories', 'tables'));
    }

    public function menu()
    {
        $categories = Category::with(['menuItems' => function($query) {
            $query->where('is_available', true);
        }])->get();
        
        return view('customer.menu', compact('categories'));
    }

    public function bookTable()
    {
        $tables = Table::where('status', 'available')->get();
        return view('customer.book-table', compact('tables'));
    }

    public function storeReservation(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'party_size' => 'required|integer|min:1',
        ]);

        // Check if table is available at the requested time
        $table = Table::findOrFail($request->table_id);
        if ($table->status !== 'available') {
            return redirect()->back()->with('error', 'Selected table is not available for booking.');
        }

        Reservation::create($request->all());

        return redirect()->route('customer.book-table')->with('success', 'Table reserved successfully!');
    }

    public function order()
    {
        $categories = Category::with(['menuItems' => function($query) {
            $query->where('is_available', true);
        }])->get();
        
        $tables = Table::where('status', 'available')->get();
        
        return view('customer.order', compact('categories', 'tables'));
    }

    public function storeDraftOrder(Request $request)
    {
        $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'menu_items' => 'required|array',
            'menu_items.*.id' => 'required|exists:menu_items,id',
            'menu_items.*.quantity' => 'required|integer|min:1',
        ]);

        // Create draft order (not yet confirmed)
        $order = new Order();
        $order->table_id = $request->table_id;
        $order->customer_id = Auth::check() ? Auth::user()->id : null;
        $order->status = 'draft'; // New status for draft orders
        $order->payment_status = 'pending';
        $order->total_amount = 0;
        $order->save();

        // Add order items
        $totalAmount = 0;
        foreach ($request->menu_items as $item) {
            $menuItem = MenuItem::findOrFail($item['id']);

            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->menu_item_id = $item['id'];
            $orderItem->quantity = $item['quantity'];
            $orderItem->price = $menuItem->price;
            $orderItem->save();

            $totalAmount += $menuItem->price * $item['quantity'];
        }

        // Update total amount
        $order->total_amount = $totalAmount;
        $order->save();

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'message' => 'Draft order created successfully!'
        ]);
    }

    public function confirmOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Only allow confirmation if order is in draft status
        if ($order->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Order cannot be confirmed.'
            ], 400);
        }

        // Check stock and update inventory
        foreach ($order->orderItems as $orderItem) {
            $menuItem = $orderItem->menuItem;
            if ($menuItem->stock_quantity < $orderItem->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Not enough stock for {$menuItem->name}."
                ], 400);
            }

            // Update stock
            $menuItem->stock_quantity -= $orderItem->quantity;
            $menuItem->save();
        }

        // Update order status
        $order->status = 'pending';
        $order->save();

        // Reserve table if one was selected
        if ($order->table_id) {
            $table = $order->table;
            if ($table->status !== 'available') {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected table is not available.'
                ], 400);
            }
            $table->status = 'reserved';
            $table->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Order confirmed successfully!',
            'redirect' => route('customer.order.confirmation', $order->id)
        ]);
    }

    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);

        // Only allow cancellation if order is in draft status
        if ($order->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Order cannot be cancelled.'
            ], 400);
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully!'
        ]);
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'table_id' => 'nullable|exists:tables,id', // Make table_id optional for direct orders
            'menu_items' => 'required|array',
            'menu_items.*.id' => 'required|exists:menu_items,id',
            'menu_items.*.quantity' => 'required|integer|min:1',
        ]);

        // Create order
        $order = new Order();
        $order->table_id = $request->table_id; // Can be null for direct orders
        $order->customer_id = Auth::check() ? Auth::user()->id : null;
        $order->status = 'pending';
        $order->payment_status = 'pending'; // Payment will be handled by cashier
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

        // Only reserve table if one was selected
        if ($request->table_id) {
            $table = Table::findOrFail($request->table_id);
            if ($table->status !== 'available') {
                $order->delete();
                return redirect()->back()->with('error', 'Selected table is not available.');
            }
            $table->status = 'reserved';
            $table->save();
        }

        return redirect()->route('customer.order.confirmation', $order->id)->with('success', 'Order placed successfully!');
    }

    public function orderConfirmation($id)
    {
        $order = Order::with(['table', 'orderItems.menuItem'])
            ->findOrFail($id);
            
        return view('customer.order-confirmation', compact('order'));
    }
}