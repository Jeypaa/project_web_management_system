@extends('waiter.layout')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Orders List</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Table</th>
                <th>Status</th>
                <th>Item</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->order->table->table_number ?? '-' }}</td>

                <td>
                    @if($item->status == 'not ready')
                        <span class="badge bg-danger">Not Ready</span>
                    @elseif($item->status == 'confirmed')
                        <span class="badge bg-warning">Ready</span>
                    @else
                        <span class="badge bg-success">Completed</span>
                    @endif
                </td>

                <td>{{ $item->menu->name }}</td>

                <td>
                    @if($item->status != 'completed')
                    <form method="POST" action="{{ route('waiter.item.update-status', $item->id) }}">
                        @csrf
                        @method('PUT')
                        <button class="btn btn-success btn-sm">Mark Completed</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
