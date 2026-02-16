@extends('layouts.app')

@section('title', 'Orders - Admin Dashboard')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Orders Management</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Orders</h5>
        </div>
        <div class="card-body">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Table</th>
                                <th>Items</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Ready</th>
                                <th>Order Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>
                                        @if($order->customer)
                                            {{ $order->customer->name }}
                                        @else
                                            Guest
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->table)
                                            Table {{ $order->table->table_number }}
                                        @else
                                            Takeout
                                        @endif
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0">
                                            @foreach($order->orderItems as $item)
                                                <li>{{ $item->menuItem->name }} x {{ $item->quantity }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'info' }}">
                                            {{ $order->payment_status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($order->ready_count == -1)
                                            <span class="badge bg-secondary">Belum dibuat</span>
                                        @elseif ($order->ready_count == 0)
                                            <span class="badge bg-warning text-dark">Sedang dibuat</span>
                                        @else
                                            <span class="badge bg-success">{{ $order->ready_count }}</span>
                                        @endif

                                        <div class="mt-1 d-flex gap-1">

                                            <!-- - button -->
                                            <form action="{{ route('admin.orders.update-ready', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="change" value="-1">
                                                <button class="btn btn-sm btn-outline-danger">-</button>
                                            </form>

                                            <!-- + button -->
                                            <form action="{{ route('admin.orders.update-ready', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="change" value="1">
                                                <button class="btn btn-sm btn-outline-success">+</button>
                                            </form>

                                        </div>
                                    </td>


                                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                                            @if($order->status === 'pending')
                                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="preparing">
                                                    <button type="submit" class="btn btn-sm btn-warning">Start Preparing</button>
                                                </form>
                                            @elseif($order->status === 'preparing')
                                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="ready">
                                                    <button type="submit" class="btn btn-sm btn-success">Mark Ready</button>
                                                </form>
                                            @elseif($order->status === 'ready')
                                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="btn btn-sm btn-primary">Complete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $orders->links() }}
                </div>
            @else
                <p class="text-muted text-center">No orders found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
