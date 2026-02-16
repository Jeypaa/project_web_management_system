@extends('layouts.app')

@section('title', 'Reservations - Admin Dashboard')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Reservations Management</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Reservations</h5>
        </div>
        <div class="card-body">
            @if($reservations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Reservation ID</th>
                                <th>Customer</th>
                                <th>Table</th>
                                <th>Date & Time</th>
                                <th>Guests</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $reservation)
                                <tr>
                                    <td>#{{ $reservation->id }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $reservation->customer_name }}</strong><br>
                                            <small class="text-muted">{{ $reservation->customer_email }}</small><br>
                                            <small class="text-muted">{{ $reservation->customer_phone }}</small>
                                        </div>
                                    </td>
                                    <td>Table {{ $reservation->table->table_number }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $reservation->reservation_date }}</strong><br>
                                            <small class="text-muted">{{ $reservation->reservation_time }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $reservation->number_of_guests }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </td>
                                    <td>{{ $reservation->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.reservations.show', $reservation->id) }}" class="btn btn-sm btn-info">View</a>
                                            @if($reservation->status === 'pending')
                                                <form action="{{ route('admin.reservations.update-status', $reservation->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                                </form>
                                                <form action="{{ route('admin.reservations.update-status', $reservation->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $reservations->links() }}
                </div>
            @else
                <p class="text-muted text-center">No reservations found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
