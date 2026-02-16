<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\Order;
use App\Models\Reservation;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'completedOrders'
        ));
    }

    public function tables()
    {
        $tables = Table::all();
        return view('admin.tables', compact('tables'));
    }

    public function createTable()
    {
        return view('admin.create-table');
    }

    public function storeTable(Request $request)
    {
        $request->validate([
            'table_number' => 'required|unique:tables',
            'capacity' => 'required|integer|min:1',
        ]);

        Table::create([
            'table_number' => $request->table_number,
            'capacity' => $request->capacity,
            'status' => 'available',
        ]);

        return redirect()->route('admin.tables')->with('success', 'Table created successfully.');
    }

    public function editTable($id)
    {
        $table = Table::findOrFail($id);
        return view('admin.edit-table', compact('table'));
    }

    public function updateTable(Request $request, $id)
    {
        $table = Table::findOrFail($id);
        
        $request->validate([
            'table_number' => 'required|unique:tables,table_number,'.$id,
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,unavailable,reserved',
        ]);

        $table->update($request->all());

        return redirect()->route('admin.tables')->with('success', 'Table updated successfully.');
    }

    public function deleteTable($id)
    {
        $table = Table::findOrFail($id);
        $table->delete();

        return redirect()->route('admin.tables')->with('success', 'Table deleted successfully.');
    }

    public function orders()
    {
        $orders = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with(['table', 'orderItems.menuItem', 'customer'])
            ->findOrFail($id);

        return view('admin.show-order', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    public function reservations()
    {
        $reservations = Reservation::with(['table', 'customer'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.reservations', compact('reservations'));
    }

    public function showReservation($id)
    {
        $reservation = Reservation::with(['table', 'customer'])
            ->findOrFail($id);

        return view('admin.show-reservation', compact('reservation'));
    }

    public function updateReservationStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->status = $request->status;
        $reservation->save();

        return redirect()->back()->with('success', 'Reservation status updated successfully.');
    }

   public function updateReadyStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $change = intval($request->input('change', 0));

    if ($order->ready_count == -1 && $change > 0) {
        $order->ready_count = 1;
    }
    elseif ($order->ready_count == -1 && $change < 0) {
        $order->ready_count = -1;
    }
    else {
        $order->ready_count += $change;
        if ($order->ready_count < -1) {
            $order->ready_count = -1;
        }
    }

    if ($order->ready_count > 0) {
        $order->status = 'ready';
    } elseif ($order->ready_count == -1) {
        $order->status = 'pending';
    } else {
        $order->status = 'preparing';
    }

    $order->save();

    return redirect()->back()->with('success', 'Ready status updated.');
}

}