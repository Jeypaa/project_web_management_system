@extends('layouts.app')

@section('title', 'Add Table - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Add New Table</h1>
    
    <div class="row">
        <div class="col-md-6">
            <form action="{{ route('admin.tables.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="table_number" class="form-label">Table Number</label>
                    <input type="text" class="form-control" id="table_number" name="table_number" required>
                    @error('table_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" min="1" required>
                    @error('capacity')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Add Table</button>
                    <a href="{{ route('admin.tables') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection