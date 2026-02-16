@extends('layouts.app')

@section('title', 'Edit Ingredient - Admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Ingredient</h1>

    <form action="{{ route('admin.ingredients.update', $ingredient->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Ingredient Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $ingredient->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" name="unit" id="unit" value="{{ old('unit', $ingredient->unit) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="stock_quantity" class="form-label">Stock Quantity</label>
            <input type="number" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', $ingredient->stock_quantity) }}" class="form-control" required min="0">
        </div>

        <button type="submit" class="btn btn-primary">Update Ingredient</button>
        <a href="{{ route('admin.ingredients.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
