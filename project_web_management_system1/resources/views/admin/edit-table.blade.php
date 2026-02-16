@extends('layouts.app')

@section('title', 'Edit Table - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Table</h1>
    
    <div class="row">
        <div class="col-md-6">
            <form action="{{ route('admin.tables.update', $table->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="table_number" class="form-label">Table Number</label>
                    <input type="text" class="form-control" id="table_number" name="table_number" value="{{ $table->table_number }}" required>
                    @error('table_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" value="{{ $table->capacity }}" min="1" required>
                    @error('capacity')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="available" {{ $table->status === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ $table->status === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        <option value="reserved" {{ $table->status === 'reserved' ? 'selected' : '' }}>Reserved</option>
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Table</button>
                    <a href="{{ route('admin.tables') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection