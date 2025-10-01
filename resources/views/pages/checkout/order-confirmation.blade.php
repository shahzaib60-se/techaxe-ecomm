@extends('layouts.app')
@section('title', 'Order Confirmation')
@section('content')

<!-- order details Section -->
<section class="py-5 text-center">
  <div class="container">
    <div class="row align-items-center">
      <!-- Left: Image -->
      <div class="col-md-5">
        <img src="{{ asset('images/shopsc2/orderconfirmimage.png') }}" class="img-fluid" alt="Order confirmed">
      </div>

      <!-- Right: Confirmation Message -->
      <div class="col-md-7 text-md-start mt-4 mt-md-0">
        <h2 class="fw-bold display-5 mb-3 text-md-start text-center">
          Your order has been<br>
          <span class="text-primary">confirmed successfully!</span>
        </h2>
        <p class="mb-4 fs-5 text-md-start text-center">
          We will send you a shipping confirmation email as soon as your order ships.
        </p>

        <!-- Grid with order info -->
        <div class="row g-5">
          <div class="col-sm-6">
            <div class="border p-3 rounded bg-light">
              <strong class="d-block">Order Number</strong>
              <span>#{{ $billing->order_number }}</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="border p-3 rounded bg-light">
              <strong class="d-block">Order Date</strong>
              <span>{{ $billing->created_at->format('F d, Y') }}</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="border p-3 rounded bg-light">
              <strong class="d-block">Status</strong>
              <span>{{ $billing->order_status }}</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="border p-3 rounded bg-light">
              <strong class="d-block">Expected Delivery</strong>
              <span>{{ \Carbon\Carbon::parse($billing->expected_delivery_date)->format('F d, Y') }}</span>
            </div>
          </div>
        </div>

        <a href="{{ route('shop.page') }}" class="btn btn-primary mt-4 px-4">Back to Shop</a>
      </div>
    </div>
  </div>
</section>

<!-- Hot Sale Section -->
<section class="py-5 bg-white">
  <div class="container position-relative">
    <!-- Section Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div class="position-relative">
        <img src="path/to/heading-bg.png" alt="Hot Sale Background" class="position-absolute top-0 start-0" style="z-index: -1; width: 200px; height: auto;">
        <h3 class="mb-0 fw-bold">Recommended For You</h3>
      </div>
      <div>
        <button class="btn btn-outline-secondary btn-sm me-2" id="hotLeft">
          <i class="bi bi-arrow-left"></i>
        </button>
        <button class="btn btn-outline-secondary btn-sm" id="hotRight">
          <i class="bi bi-arrow-right"></i>
        </button>
      </div>
    </div>

    <!-- Scrollable Hot Sale Cards -->
    <div class="d-flex overflow-auto pb-3" id="hotScroll" style="scroll-behavior: smooth;">

      <!-- Product Card -->
      <div class="me-3" style="min-width: 250px;">
        <div class="card border-0 shadow-sm">

          <!-- Top Grey Section -->
          <div class="bg-light p-3 position-relative">
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
            <div class="d-flex justify-content-center">
              <img src="{{asset('images/hotsale/hotsale1.png')}}" alt="Product" class="img-fluid" style="max-height: 120px;">
            </div>
            <div class="mt-3">
              <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-warning" style="width: 70%;"></div>
              </div>
              <small class="text-muted mt-1 d-block">58 stocks left</small>
            </div>
          </div>

          <!-- Bottom White Section -->
          <div class="bg-white p-3">
            <h6 class="fw-bold mb-1">Wireless Headphones</h6>
            <p class="mb-1 text-primary fw-semibold">$49.99</p>
            <p class="mb-2 text-muted text-decoration-line-through">$79.99</p>
            <div class="d-flex justify-content-between align-items-center">
              <button class="btn btn-sm btn-outline-primary add-to-cart"
                data-name="Wireless Headphones"
                data-price="49.99"
                data-image="{{ asset('images/categories/printers.png') }}">
                Add to Cart
              </button>
              <button class="btn btn-sm btn-light wishlist-button"
                data-name="printer"
                data-image="{{ asset('images/categories/printers.png') }}"
                data-price="30.99">
                <i class="bi bi-heart"></i>
              </button>
            </div>
          </div>

        </div>
      </div>

      <!-- Repeat Product Card for more items -->
      <!-- ... -->
      <!-- Product Card -->
      <div class="me-3" style="min-width: 250px;">
        <div class="card border-0 shadow-sm">

          <!-- Top Grey Section -->
          <div class="bg-light p-3 position-relative">
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
            <div class="d-flex justify-content-center">
              <img src="{{asset('images/hotsale/hotsale1.png')}}" alt="Product" class="img-fluid" style="max-height: 120px;">
            </div>
            <div class="mt-3">
              <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-warning" style="width: 70%;"></div>
              </div>
              <small class="text-muted mt-1 d-block">58 stocks left</small>
            </div>
          </div>

          <!-- Bottom White Section -->
          <div class="bg-white p-3">
            <h6 class="fw-bold mb-1">Wireless Headphones</h6>
            <p class="mb-1 text-primary fw-semibold">$49.99</p>
            <p class="mb-2 text-muted text-decoration-line-through">$79.99</p>
            <div class="d-flex justify-content-between align-items-center">
              <button class="btn btn-sm btn-outline-primary add-to-cart"
                data-name="Wireless Headphones"
                data-price="49.99"
                data-image="{{ asset('images/categories/printers.png') }}">
                Add to Cart
              </button>
              <button class="btn btn-sm btn-light wishlist-button"
                data-name="printer"
                data-image="{{ asset('images/categories/printers.png') }}"
                data-price="30.99">
                <i class="bi bi-heart"></i>
              </button>
            </div>
          </div>

        </div>
      </div>

      <!-- Product Card -->
      <div class="me-3" style="min-width: 250px;">
        <div class="card border-0 shadow-sm">

          <!-- Top Grey Section -->
          <div class="bg-light p-3 position-relative">
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
            <div class="d-flex justify-content-center">
              <img src="{{asset('images/hotsale/hotsale1.png')}}" alt="Product" class="img-fluid" style="max-height: 120px;">
            </div>
            <div class="mt-3">
              <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-warning" style="width: 70%;"></div>
              </div>
              <small class="text-muted mt-1 d-block">58 stocks left</small>
            </div>
          </div>

          <!-- Bottom White Section -->
          <div class="bg-white p-3">
            <h6 class="fw-bold mb-1">Wireless Headphones</h6>
            <p class="mb-1 text-primary fw-semibold">$49.99</p>
            <p class="mb-2 text-muted text-decoration-line-through">$79.99</p>
            <div class="d-flex justify-content-between align-items-center">
              <button class="btn btn-sm btn-outline-primary add-to-cart"
                data-name="Wireless Headphones"
                data-price="49.99"
                data-image="{{ asset('images/categories/printers.png') }}">
                Add to Cart
              </button>
              <button class="btn btn-sm btn-light wishlist-button"
                data-name="printer"
                data-image="{{ asset('images/categories/printers.png') }}"
                data-price="30.99">
                <i class="bi bi-heart"></i>
              </button>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
@endsection
