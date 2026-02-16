@extends('layouts.app')

@section('title', 'Reservation Details - Admin Dashboard')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Reservation Details #{{ $reservation->id }}</h1>
        <a href="{{ route('admin.reservations') }}" class="btn btn-secondary">Back to Reservations</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Reservation Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Customer Details</h6>
                            <p><strong>Name:</strong> {{ $reservation->customer_name }}</p>
                            <p><strong>Email:</strong> {{ $reservation->customer_email }}</p>
                            <p><strong>Phone:</strong> {{ $reservation->customer_phone }}</p>
                            <p><strong>Number of Guests:</strong> {{ $reservation->number_of_guests }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Reservation Details</h6>
                            <p><strong>Reservation ID:</strong> #{{ $reservation->id }}</p>
                            <p><strong>Table:</strong> Table {{ $reservation->table->table_number }}</p>
                            <p><strong>Date:</strong> {{ $reservation->reservation_date }}</p>
                            <p><strong>Time:</strong> {{ $reservation->reservation_time }}</p>
                            <p><strong>Status:</strong>
                                <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ $reservation->status }}
                                </span>
                            </p>
                            <p><strong>Created:</strong> {{ $reservation->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($reservation->special_requests)
                        <h6>Special Requests</h6>
                        <p>{{ $reservation->special_requests }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Update Reservation Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reservations.update-status', $reservation->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Reservation Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Table Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Table Number:</strong> {{ $reservation->table->table_number }}</p>
                    <p><strong>Capacity:</strong> {{ $reservation->table->capacity }}</p>
                    <p><strong>Status:</strong>
                        <span class="badge bg-{{ $reservation->table->status === 'available' ? 'success' : ($reservation->table->status === 'reserved' ? 'warning' : 'danger') }}">
                            {{ $reservation->table->status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
