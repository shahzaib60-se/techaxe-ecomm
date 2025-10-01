@extends('layouts.app')
@section('title', 'Shipping Details')
@section('content')

<!-- Breadcrumb Section -->
<div class="container-fluid bg-light py-2">
  <div class="container d-flex align-items-center">
    <i class="bi bi-house-door-fill me-2"></i>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item"><a href="#">chackout</a></li>

      </ol>
    </nav>
  </div>
</div>

<section class="py-5 bg-light">
  <div class="container">
    <h3 class="mb-4 fw-bold">Shipping Details</h3>

    <!-- ✅ Entire Form wraps both left & right columns -->
    <form action="{{ route('checkout.shipping.store') }}" method="POST">
      @csrf

      <div class="row g-4"> <!-- g-4 adds horizontal spacing -->

        <!-- ✅ Left: Shipping Form -->
        <div class="col-lg-8">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>First name</label>
              <input type="text" class="form-control" name="first_name" placeholder="Enter first name">
            </div>
            <div class="col-md-6 mb-3">
              <label>Last name</label>
              <input type="text" class="form-control" name="last_name" placeholder="Enter last name">
            </div>
            <div class="col-md-6 mb-3">
              <label>Phone</label>
              <input type="text" class="form-control" name="phone" placeholder="Enter phone">
            </div>
            <div class="col-md-6 mb-3">
              <label>Email</label>
              <input type="email" class="form-control" name="email" placeholder="Enter email">
            </div>
            <div class="col-12 mb-3">
              <label>Address</label>
              <input type="text" class="form-control" name="address" placeholder="Enter address">
            </div>
            <div class="col-md-4 mb-3">
              <label>State</label>
              <select class="form-select" name="state">
                <option>Select state</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label>Country / Region</label>
              <select class="form-select" name="country">
                <option>Select country</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label>Zip Code</label>
              <input type="text" class="form-control" name="zip_code" placeholder="Zip code">
            </div>
            <div class="col-12 mb-3 form-check">
              <input class="form-check-input" type="checkbox" id="sameAddress" name="ship_to_different">
              <label class="form-check-label" for="sameAddress">Ship to a different address</label>
            </div>
            <div class="col-12 mb-4">
              <h3 class="mt-4 fw-bold">Additional Info</h3>
              <label>Order Notes (Optional)</label>
              <textarea class="form-control" name="order_notes" rows="3" placeholder="Notes about your order..."></textarea>
            </div>
          </div>
        </div>

        <!-- ✅ Right: Order Summary (inside the same form) -->
        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">
              <h5 class="mb-3">Order Summary</h5>
              <ul class="list-group list-group-flush mb-3">
                @foreach ($items as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div class="col-md-3">
                    <img src="{{ asset($item->image) }}" class="img-fluid" alt="{{ $item->name }}">
                  </div>
                  <div class="col-md-6">
                    <span>{{ $item->name }} x{{ $item->quantity }}</span>
                  </div>
                  <strong>${{ number_format($item->price * $item->quantity, 2) }}</strong>
                </li>
                @endforeach
              </ul>
              <div class="d-flex justify-content-between mb-2">
                <span>Subtotal:</span>
                <span>${{ number_format($total, 2) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>GST Tax:</span>
                <span>$0.00</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>Shipping:</span>
                <span>(Free Delivery)</span>
              </div>
              <hr>
              <div class="d-flex justify-content-between fw-bold mb-3">
                <span>Total:</span>
                <span class="text-primary">${{ number_format($total, 2) }}</span>
              </div>
              <button type="submit" class="btn btn-primary w-100">Proceed to Payment</button>
            </div>
          </div>
        </div>

      </div> <!-- /.row -->
    </form>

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