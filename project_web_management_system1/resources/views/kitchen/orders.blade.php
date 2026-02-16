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
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->table ? $order->table->table_number : 'Takeout' }}</td>
                                    <td>
                        <ul class="list-unstyled mb-0">
                            @foreach($order->orderItems as $item)
                                <li class="d-flex justify-content-between align-items-center mb-2">
                                <span>{{ $item->menuItem->name }} x {{ $item->quantity }}</span>

                            @if($item->status !== 'confirmed')
                            <form method="POST" action="{{ route('kitchen.items.ready', $item->id) }}">
                                @csrf
                                @method('PUT')
                                    <button class="btn btn-primary btn-sm">Mark Ready</button>
                            </form>
                                    @else
                                    <span class="badge bg-success ms-2">Ready</span>
                                @endif
                                 </li>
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
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                                                Update Status
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button type="submit" class="dropdown-item {{ $order->status === 'confirmed' ? 'active' : '' }}">
                                                            Confirmed
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="pending">
                                                        <button type="submit" class="dropdown-item {{ $order->status === 'pending' ? 'active' : '' }}">
                                                            Pending
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="preparing">
                                                        <button type="submit" class="dropdown-item {{ $order->status === 'preparing' ? 'active' : '' }}">
                                                            Preparing
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="ready">
                                                        <button type="submit" class="dropdown-item {{ $order->status === 'ready' ? 'active' : '' }}">
                                                            Ready
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="completed">
                                                        <button type="submit" class="dropdown-item {{ $order->status === 'completed' ? 'active' : '' }}">
                                                            Completed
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