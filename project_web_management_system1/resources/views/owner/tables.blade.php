@extends('layouts.app')

@section('title', 'Tables - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Tables</h1>
    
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No tables found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection