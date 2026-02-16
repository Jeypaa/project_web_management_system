@extends('layouts.app')

@section('title', 'Orders - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Orders</h1>
    
    <div class="card">
        <div class="card-body">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Table</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->table ? $order->table->table_number : 'Takeout' }}</td>
                                    <td>{{ $order->customer ? $order->customer->name : 'Guest' }}</td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'unpaid' ? 'danger' : 'warning') }}">
                                            {{ $order->payment_status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('cashier.orders.view', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <div class="dropdown d-inline">
                                            <button class="btn btn-sm btn-outline-success dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                                                Payment
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <form action="{{ route('cashier.orders.update-payment', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="payment_status" value="paid">
                                                        <button type="submit" class="dropdown-item {{ $order->payment_status === 'paid' ? 'active' : '' }}">
                                                            <i class="fas fa-check me-2"></i>Paid
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('cashier.orders.update-payment', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="payment_status" value="pending">
                                                        <button type="submit" class="dropdown-item {{ $order->payment_status === 'pending' ? 'active' : '' }}">
                                                            <i class="fas fa-clock me-2"></i>Pending
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('cashier.orders.update-payment', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="payment_status" value="unpaid">
                                                        <button type="submit" class="dropdown-item {{ $order->payment_status === 'unpaid' ? 'active' : '' }}">
                                                            <i class="fas fa-times me-2"></i>Unpaid
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No orders found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection