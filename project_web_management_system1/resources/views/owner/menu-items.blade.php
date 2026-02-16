@extends('layouts.app')

@section('title', 'Menu Items - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Menu Items</h1>
    
    <div class="card">
        <div class="card-body">
            @if($menuItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menuItems as $item)
                                <tr>
                                    <td>
                                        @if($item->image)
                                            <img src="{{ asset('images/menu/' . $item->image) }}" alt="{{ $item->name }}" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-utensils text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->stock_quantity <= 5 ? 'danger' : 'success' }}">
                                            {{ $item->stock_quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $item->is_available ? 'success' : 'danger' }}">
                                            {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No menu items found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection