@extends('layouts.app')

@section('title', 'Cashier Dashboard - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Cashier Dashboard</h1>
    
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2>{{ App\Models\Order::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Paid Orders</h5>
                    <h2>{{ App\Models\Order::where('payment_status', 'paid')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Pending Payments</h5>
                    <h2>{{ App\Models\Order::where('payment_status', 'pending')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Unpaid Orders</h5>
                    <h2>{{ App\Models\Order::where('payment_status', 'unpaid')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body">
                    @if($recentOrders = App\Models\Order::with('table')->orderBy('created_at', 'desc')->limit(5)->get())
                        @if($recentOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Table</th>
                                            <th>Amount</th>
                                            <th>Payment</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentOrders as $order)
                                            <tr>
                                                <td>#{{ $order->id }}</td>
                                                <td>{{ $order->table ? $order->table->table_number : 'N/A' }}</td>
                                                <td>${{ number_format($order->total_amount, 2) }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'unpaid' ? 'danger' : 'warning') }}">
                                                        {{ $order->payment_status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('cashier.orders.view', $order->id) }}" class="btn btn-sm btn-outline-primary">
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
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Today's Revenue</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <h2>${{ number_format(App\Models\Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total_amount'), 2) }}</h2>
                        <p class="text-muted">Total revenue from paid orders today</p>
                    </div>
                </div>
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
                            <a href="{{ route('cashier.orders') }}" class="btn btn-primary w-100">
                                <i class="fas fa-receipt me-2"></i>View All Orders
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('cashier.orders') }}?filter=pending" class="btn btn-warning w-100">
                                <i class="fas fa-clock me-2"></i>Pending Payments
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('cashier.orders') }}?filter=paid" class="btn btn-success w-100">
                                <i class="fas fa-check me-2"></i>Paid Orders
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('cashier.orders') }}?filter=unpaid" class="btn btn-danger w-100">
                                <i class="fas fa-times me-2"></i>Unpaid Orders
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection