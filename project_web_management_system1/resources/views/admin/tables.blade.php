@extends('layouts.app')

@section('title', 'Manage Tables - Restaurant')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manage Tables</h1>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Table
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            @if($tables->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Table Number</th>
                                <th>Capacity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tables as $table)
                                <tr>
                                    <td>{{ $table->table_number }}</td>
                                    <td>{{ $table->capacity }}</td>
                                    <td>
                                        <span class="badge bg-{{ $table->status === 'available' ? 'success' : ($table->status === 'unavailable' ? 'danger' : 'warning') }}">
                                            {{ $table->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.tables.edit', $table->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.tables.delete', $table->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this table?')">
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
                    <p class="text-muted">No tables found.</p>
                    <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New Table
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection