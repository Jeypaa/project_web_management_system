@extends('layouts.app')

@section('title', 'Menu - Restaurant')

@section('content')
<div class="container">
    <h1 class="mb-4">Our Menu</h1>
    
    @foreach($categories as $category)
        @if($category->menuItems->count() > 0)
            <div class="mb-5">
                <h2 class="border-bottom pb-2 mb-4">{{ $category->name }}</h2>
                <div class="row">
                    @foreach($category->menuItems as $item)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                @if($item->image)
                                    <img src="{{ asset('images/menu/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-utensils fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $item->name }}</h5>
                                    <p class="card-text">{{ $item->description }}</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold">${{ number_format($item->price, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
    
    <div class="text-center mt-5">
        <a href="{{ route('customer.order') }}" class="btn btn-primary btn-lg">Place an Order</a>
    </div>
</div>
@endsection