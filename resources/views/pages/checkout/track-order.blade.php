@extends('layouts.app')
@section('title', 'Track Order')
@section('content')

<!-- Breadcrumb Section -->
<div class="container-fluid bg-light py-2">
    <div class="container d-flex align-items-center">
        <i class="bi bi-house-door-fill me-2"></i>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Checkout</a></li>

            </ol>
        </nav>
    </div>
</div>

<!-- Track Your Order Section -->
<section class="py-5 bg-light text-center">
    <div class="container">
        <h2 class="fw-bold display-5 mb-3">Track Your <span class="text-primary">Order</span></h2>
        <p class="fs-5 mb-5">Enter your number below to quickly track the status of your order and stay updated on your delivery</p>

        <!-- Search bar -->
        <form action="{{ route('track.order.search') }}" method="POST" class="input-group mx-auto mb-5" style="max-width: 500px;">
            @csrf
            <input type="text" name="order_number" class="form-control" placeholder="Enter Order Number" required>
            <button class="btn btn-primary"><i class="bi bi-search"></i></button>
        </form>


        <!-- Order Details Box -->
        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(isset($billing) && isset($shipping))
        <div class="bg-white p-4 rounded shadow-sm text-start">
            <div class="mb-4 d-flex justify-content-between flex-wrap">
                <div><strong>Order #{{ $billing->order_number }}</strong> – {{ $billing->created_at->format('F d, Y') }} – {{ count($shipping->cart_items) }} Products</div>
            </div>

            <!-- Progress line -->
            @php
            $statusSteps = ['Order Received', 'Processing', 'On the Way', 'Delivered'];
            $currentStep = array_search($billing->order_status, $statusSteps);
            @endphp

            <div class="order-progress position-relative mb-5">
                <div class="progress-line bg-light position-absolute top-50 start-0 w-100" style="height: 4px;"></div>
                <div class="row text-center position-relative z-1">
                    @foreach($statusSteps as $index => $label)
                    <div class="col">
                        <div class="step">
                            <div class="circle {{ $index <= $currentStep ? 'bg-primary' : 'bg-secondary' }} text-white">{{ $index + 1 }}</div>
                            <small class="d-block mt-2">{{ $label }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Addresses -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <strong>Billing Address</strong>
                    <p>{{ $shipping->first_name }} {{ $shipping->last_name }}<br>{{ $shipping->address }}, {{ $shipping->state }}<br>{{ $shipping->email }}</p>
                </div>
                <div class="col-md-3">
                    <strong>Shipping Address</strong>
                    <p>{{ $shipping->first_name }} {{ $shipping->last_name }}<br>{{ $shipping->address }}, {{ $shipping->state }}<br>{{ $shipping->email }}</p>
                </div>
                <div class="col-md-3">
                    <strong>Order No</strong>
                    <p>#{{ $billing->order_number }}</p>
                </div>
                <div class="col-md-3">
                    <strong>Payment Method</strong>
                    <p>{{ $billing->payment_method }}</p>
                </div>
            </div>

            <!-- Product Cards -->
            @if(isset($cartItems) && count($cartItems) > 0)
            <div class="row">
                @foreach($cartItems as $item)
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body d-flex">
                            <img src="{{ $item['image'] }}" class="img-fluid me-3" style="width: 60px;" alt="{{ $item['name'] ?? 'Product' }}">
                            <div>
                                <h6>{{ $item['name'] }}</h6>
                                <p>${{ number_format($item['price'], 2) }} x {{ $item['quantity'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p>No products found in this order.</p>
            @endif

        </div>
       @endif
    </div> <!-- closes .container -->
</section>
@endsection