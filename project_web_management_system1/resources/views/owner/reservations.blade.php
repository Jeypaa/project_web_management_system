@extends('layouts.app')

@section('title', 'Reservations - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Reservations</h1>
    
    <div class="card">
        <div class="card-body">
            @if($reservations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Table</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Party Size</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->customer_name }}</td>
                                    <td>
                                        <div>{{ $reservation->customer_email }}</div>
                                        <div>{{ $reservation->customer_phone }}</div>
                                    </td>
                                    <td>{{ $reservation->table ? $reservation->table->table_number : 'N/A' }}</td>
                                    <td>{{ $reservation->reservation_date }}</td>
                                    <td>{{ $reservation->reservation_time }}</td>
                                    <td>{{ $reservation->party_size }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">No reservations found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection