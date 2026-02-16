@extends('layouts.app')

@section('title', 'Home - Restaurant')

@section('content')
<div class="container">
    <div class="jumbotron bg-primary text-white p-5 rounded mb-4">
        <h1 class="display-4">Welcome to Our Restaurant</h1>
        <p class="lead">Experience the finest dining with our delicious menu and excellent service.</p>
        <hr class="my-4">
        <p>Book a table for advance reservations or order for immediate onsite dining.</p>
        <a class="btn btn-light btn-lg" href="{{ route('customer.order') }}" role="button">Order</a>
        <a class="btn btn-outline-light btn-lg ms-2" href="{{ route('customer.book-table') }}" role="button">Book Table</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Delicious Food</h5>
                    <p class="card-text">Our chefs prepare the most delicious dishes using fresh ingredients.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Quick Service</h5>
                    <p class="card-text">We value your time and ensure quick service without compromising quality.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Made with Love</h5>
                    <p class="card-text">Every dish is prepared with passion and attention to detail.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Featured Categories</h2>
        </div>
        @foreach($categories as $category)
            @if($category->menuItems->count() > 0)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text">{{ $category->menuItems->count() }} items</p>
                            <a href="{{ route('customer.menu') }}" class="btn btn-primary">View Items</a>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection