@extends('layouts.app')

@section('title', 'Kitchen Dashboard - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Kitchen Dashboard</h1>
    
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Menu Items</h5>
                    <h2>{{ App\Models\MenuItem::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Available Items</h5>
                    <h2>{{ App\Models\MenuItem::where('is_available', true)->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Pending Orders</h5>
                    <h2>{{ App\Models\Order::where('status', 'pending')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Preparing Orders</h5>
                    <h2>{{ App\Models\Order::where('status', 'preparing')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Low Stock Items</h5>
                </div>
                <div class="card-body">
                    @if($lowStockItems = App\Models\MenuItem::where('stock_quantity', '<=', 5)->where('is_available', true)->get())
                        @if($lowStockItems->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Stock</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lowStockItems as $item)
                                            <tr>
                                                <td>{{ $item->name }}</td>
                                                <td>
                                                    <span class="badge bg-danger">{{ $item->stock_quantity }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('kitchen.menu-items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">All items are well stocked.</p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body">
                    @if($recentOrders = App\Models\Order::with('table')->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready'])->orderBy('created_at', 'desc')->limit(5)->get())
                        @if($recentOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Table</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentOrders as $order)
                                            <tr>
                                                <td>#{{ $order->id }}</td>
                                                <td>{{ $order->table ? $order->table->table_number : 'N/A' }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                                        {{ $order->status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('kitchen.orders') }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No orders yet.</p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Low Stock Ingredients</h5>
            </div>
            <div class="card-body">
                @if($lowStockIngredients = App\Models\Ingredient::whereRaw('stock_quantity <= reorder_level')->get())
                    @if($lowStockIngredients->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Ingredient</th>
                                        <th>Current Stock</th>
                                        <th>Reorder Level</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockIngredients as $ingredient)
                                        <tr>
                                            <td>{{ $ingredient->name }}</td>
                                            <td>{{ $ingredient->stock_quantity }} {{ $ingredient->unit }}</td>
                                            <td>{{ $ingredient->reorder_level }} {{ $ingredient->unit }}</td>
                                            <td>
                                                <a href="{{ route('admin.ingredients.edit', $ingredient->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">All ingredients are well stocked.</p>
                    @endif
                @endif
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('kitchen.menu-items.create') }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus me-2"></i>Add New Menu Item
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('kitchen.menu-items') }}" class="btn btn-success w-100">
                                <i class="fas fa-utensils me-2"></i>Manage Menu Items
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('kitchen.orders') }}" class="btn btn-info w-100">
                                <i class="fas fa-receipt me-2"></i>View Orders
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('kitchen.dashboard') }}" class="btn btn-warning w-100">
                                <i class="fas fa-sync me-2"></i>Refresh Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection