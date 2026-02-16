@extends('layouts.app')

@section('title', 'Menu Item Ingredients - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Manage Ingredients for {{ $menuItem->name }}</h1>
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('kitchen.menu-items.update-ingredients', $menuItem->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Include</th>
                                <th>Ingredient Name</th>
                                <th>Current Stock</th>
                                <th>Unit</th>
                                <th>Quantity Needed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ingredients as $ingredient)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="ingredients[{{ $ingredient->id }}][included]" value="1" 
                                                {{ $menuItem->ingredients->contains($ingredient->id) ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>{{ $ingredient->name }}</td>
                                    <td>
                                        {{ $ingredient->stock_quantity }}
                                        @if($ingredient->isLowStock())
                                            <span class="badge bg-danger ms-2">Low Stock</span>
                                        @endif
                                    </td>
                                    <td>{{ $ingredient->unit }}</td>
                                    <td>
                                        <input type="number" class="form-control" name="ingredients[{{ $ingredient->id }}][quantity_needed]" 
                                            step="0.01" min="0" 
                                            value="{{ $menuItem->ingredients->find($ingredient->id)->pivot->quantity_needed ?? 0 }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Ingredients</button>
                    <a href="{{ route('kitchen.menu-items') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection