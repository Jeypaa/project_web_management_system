@extends('layouts.app')

@section('title', 'Manage Menu Items - Restaurant')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manage Menu Items</h1>
        <a href="{{ route('kitchen.menu-items.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Menu Item
        </a>

    </div>
    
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
                                <th>Actions</th>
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
                                    <td>
                                        <a href="{{ route('kitchen.menu-items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('kitchen.menu-items.delete', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this menu item?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No menu items found.</p>
                    <a href="{{ route('kitchen.menu-items.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New Menu Item
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection