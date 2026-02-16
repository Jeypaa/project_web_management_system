@extends('layouts.app')

@section('title', 'Manage Ingredients - Admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Manage Ingredients</h1>

    {{-- ALERT untuk stok rendah --}}
    @if($lowStock->count() > 0)
        <div class="alert alert-warning">
            ⚠️ <strong>Low stock alert!</strong> 
            There are {{ $lowStock->count() }} ingredient(s) running low:
            <ul class="mb-0">
                @foreach($lowStock as $item)
                    <li>{{ $item->name }} — only {{ $item->stock_quantity }} {{ $item->unit }} left!</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.ingredients.create') }}" class="btn btn-primary mb-3">+ Add Ingredient</a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Unit</th>
                        <th>Stock Quantity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ingredients as $ingredient)
                    <tr>
                        <td>{{ $ingredient->name }}</td>
                        <td>{{ $ingredient->unit }}</td>
                        <td>{{ $ingredient->stock_quantity }}</td>
                        <td>
                            @if($ingredient->stock_quantity < 5)
                                <span class="badge bg-danger">Low Stock</span>
                            @elseif($ingredient->stock_quantity < 10)
                                <span class="badge bg-warning text-dark">Running Low</span>
                            @else
                                <span class="badge bg-success">Sufficient</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.ingredients.edit', $ingredient->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.ingredients.destroy', $ingredient->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this ingredient?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
