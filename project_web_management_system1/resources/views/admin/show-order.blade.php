@extends('layouts.app')

@section('title', 'Order Details - Admin Dashboard')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Order Details #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders') }}" class="btn btn-secondary">Back to Orders</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Order Details</h6>
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Customer:</strong>
                                @if($order->customer)
                                    {{ $order->customer->name }}
                                @else
                                    Guest
                                @endif
                            </p>
                            <p><strong>Table:</strong>
                                @if($order->table)
                                    Table {{ $order->table->table_number }}
                                @else
                                    Takeout/Delivery
                                @endif
                            </p>
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Status Information</h6>
                            <p><strong>Order Status:</strong>
                                <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ $order->status }}
                                </span>
                            </p>
                            <p><strong>Payment Status:</strong>
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'info' }}">
                                    {{ $order->payment_status }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <h6>Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->menuItem->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total Amount:</th>
                                    <th>${{ number_format($order->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Update Order Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Order Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                                <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Ready</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>

            @if($order->table)
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Table Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Table Number:</strong> {{ $order->table->table_number }}</p>
                        <p><strong>Capacity:</strong> {{ $order->table->capacity }}</p>
                        <p><strong>Status:</strong>
                            <span class="badge bg-{{ $order->table->status === 'available' ? 'success' : ($order->table->status === 'reserved' ? 'warning' : 'danger') }}">
                                {{ $order->table->status }}
                            </span>
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
