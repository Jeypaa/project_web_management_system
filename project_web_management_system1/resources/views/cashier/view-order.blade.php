@extends('layouts.app')

@section('title', 'View Order - Restaurant')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Order Details</h3>
                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                        {{ $order->status }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Table:</strong> {{ $order->table ? $order->table->table_number : 'N/A' }}</p>
                            <p><strong>Customer:</strong> {{ $order->customer ? $order->customer->name : 'Guest' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                            <p><strong>Time:</strong> {{ $order->created_at->format('h:i A') }}</p>
                            <p>
                                <strong>Payment Status:</strong>
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'unpaid' ? 'danger' : 'warning') }}">
                                    {{ $order->payment_status }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <h5 class="mb-3">Order Items</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->menuItem->name }}</td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3">Total Amount:</th>
                                    <th>${{ number_format($order->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('cashier.orders') }}" class="btn btn-secondary">Back to Orders</a>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                                Update Payment Status
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <form action="{{ route('cashier.orders.update-payment', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="payment_status" value="paid">
                                        <button type="submit" class="dropdown-item {{ $order->payment_status === 'paid' ? 'active' : '' }}">
                                            <i class="fas fa-check me-2"></i>Mark as Paid
                                        </button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('cashier.orders.update-payment', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="payment_status" value="pending">
                                        <button type="submit" class="dropdown-item {{ $order->payment_status === 'pending' ? 'active' : '' }}">
                                            <i class="fas fa-clock me-2"></i>Mark as Pending
                                        </button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('cashier.orders.update-payment', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="payment_status" value="unpaid">
                                        <button type="submit" class="dropdown-item {{ $order->payment_status === 'unpaid' ? 'active' : '' }}">
                                            <i class="fas fa-times me-2"></i>Mark as Unpaid
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection