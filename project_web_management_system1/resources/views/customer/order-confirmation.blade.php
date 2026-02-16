@extends('layouts.app')

@section('title', 'Order Confirmation - Restaurant')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Order Confirmation</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        Your order has been placed successfully!
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Order Details</h5>
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Table:</strong> {{ $order->table ? $order->table->table_number : 'Takeout/Delivery' }}</p>
                            <p><strong>Status:</strong> <span class="badge bg-warning">{{ $order->status }}</span></p>
                            <p><strong>Payment Status:</strong> <span class="badge bg-info">{{ $order->payment_status }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <h5>Order Items</h5>
                            <ul class="list-group">
                                @foreach($order->orderItems as $item)
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>{{ $item->menuItem->name }} x {{ $item->quantity }}</span>
                                        <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <h4>Total Amount:</h4>
                        <h4 class="text-success">${{ number_format($order->total_amount, 2) }}</h4>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Payment Instructions:</strong> Please proceed to the cashier to complete your payment of ${{ number_format($order->total_amount, 2) }}.
                    </div>
                    
                    <div class="mt-4 text-center">
                        <a href="{{ route('customer.index') }}" class="btn btn-primary">Back to Home</a>
                        <a href="{{ route('customer.menu') }}" class="btn btn-outline-primary">View Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection