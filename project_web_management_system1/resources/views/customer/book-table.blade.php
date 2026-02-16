@extends('layouts.app')

@section('title', 'Book a Table - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Book a Table</h1>
    
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('customer.store-reservation') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="table_id" class="form-label">Select Table</label>
                        <select class="form-select" id="table_id" name="table_id" required>
                            <option value="" disabled selected>Select a table</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}">Table {{ $table->table_number }} (Capacity: {{ $table->capacity }})</option>
                            @endforeach
                        </select>
                        @error('table_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="party_size" class="form-label">Party Size</label>
                        <input type="number" class="form-control" id="party_size" name="party_size" min="1" required>
                        @error('party_size')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="reservation_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="reservation_date" name="reservation_date" required>
                        @error('reservation_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="reservation_time" class="form-label">Time</label>
                        <input type="time" class="form-control" id="reservation_time" name="reservation_time" required>
                        @error('reservation_time')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="customer_name" class="form-label">Your Name</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    @error('customer_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="customer_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="customer_email" name="customer_email" required>
                    @error('customer_email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="customer_phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                    @error('customer_phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                    
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Book Table</button>
                    <a href="{{ route('customer.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Available Tables</h5>
                </div>
                <div class="card-body">
                    @if($tables->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($tables as $table)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Table {{ $table->table_number }}
                                    <span class="badge bg-primary rounded-pill">Capacity: {{ $table->capacity }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No tables available at the moment.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Set minimum date to today
    document.getElementById('reservation_date').min = new Date().toISOString().split('T')[0];
</script>
@endpush