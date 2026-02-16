@extends('waiter.layout')

@section('content')
<div class="row">

    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h4 class="card-title">Orders Ready to Serve</h4>
                <p class="card-text">Check orders that are ready to be delivered to customers.</p>
                <a href="{{ route('waiter.orders') }}" class="btn btn-light">View Orders</a>
            </div>
        </div>
    </div>

</div>
@endsection
