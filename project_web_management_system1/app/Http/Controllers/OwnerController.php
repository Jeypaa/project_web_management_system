<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Table;
use App\Models\MenuItem;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    public function dashboard()
    {
        // Get statistics
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        
        // Get recent orders
        $recentOrders = Order::with(['table', 'customer'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Get popular menu items
        $popularItems = DB::table('order_items')
            ->select('menu_item_id', DB::raw('count(*) as order_count'), DB::raw('sum(quantity) as total_quantity'))
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->groupBy('menu_item_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();
            
        foreach ($popularItems as $item) {
            $item->menu_item = MenuItem::find($item->menu_item_id);
        }
        
        return view('owner.dashboard', compact(
            'totalOrders', 
            'totalRevenue', 
            'pendingOrders', 
            'completedOrders', 
            'recentOrders', 
            'popularItems'
        ));
    }

    public function tables()
    {
        $tables = Table::all();
        return view('owner.tables', compact('tables'));
    }

    public function menuItems()
    {
        $menuItems = MenuItem::with('category')->get();
        return view('owner.menu-items', compact('menuItems'));
    }

    public function orders()
    {
        $orders = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('owner.orders', compact('orders'));
    }

    public function reservations()
    {
        $reservations = Reservation::with('table')
            ->orderBy('reservation_date', 'asc')
            ->orderBy('reservation_time', 'asc')
            ->get();
            
        return view('owner.reservations', compact('reservations'));
    }
}