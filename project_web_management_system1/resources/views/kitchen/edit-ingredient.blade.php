@extends('layouts.app')

@section('title', 'Edit Ingredient - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Ingredient</h1>
    
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.ingredients.update', $ingredient->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Ingredient Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $ingredient->name }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="unit" class="form-label">Unit</label>
                        <select class="form-select" id="unit" name="unit" required>
                            <option value="pcs" {{ $ingredient->unit === 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                            <option value="kg" {{ $ingredient->unit === 'kg' ? 'selected' : '' }}>Kilograms (kg)</option>
                            <option value="g" {{ $ingredient->unit === 'g' ? 'selected' : '' }}>Grams (g)</option>
                            <option value="l" {{ $ingredient->unit === 'l' ? 'selected' : '' }}>Liters (l)</option>
                            <option value="ml" {{ $ingredient->unit === 'ml' ? 'selected' : '' }}>Milliliters (ml)</option>
                            <option value="tbsp" {{ $ingredient->unit === 'tbsp' ? 'selected' : '' }}>Tablespoons (tbsp)</option>
                            <option value="tsp" {{ $ingredient->unit === 'tsp' ? 'selected' : '' }}>Teaspoons (tsp)</option>
                            <option value="cup" {{ $ingredient->unit === 'cup' ? 'selected' : '' }}>Cups</option>
                        </select>
                        @error('unit')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="stock_quantity" class="form-label">Stock Quantity</label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" step="0.01" min="0" value="{{ $ingredient->stock_quantity }}" required>
                        @error('stock_quantity')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="reorder_level" class="form-label">Reorder Level</label>
                        <input type="number" class="form-control" id="reorder_level" name="reorder_level" step="0.01" min="0" value="{{ $ingredient->reorder_level }}" required>
                        @error('reorder_level')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="cost_per_unit" class="form-label">Cost per Unit ($)</label>
                        <input type="number" class="form-control" id="cost_per_unit" name="cost_per_unit" step="0.01" min="0" value="{{ $ingredient->cost_per_unit }}" required>
                        @error('cost_per_unit')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $ingredient->description }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Ingredient</button>
                    <a href="{{ route('admin.ingredients') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection