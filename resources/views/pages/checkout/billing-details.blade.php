@extends('layouts.app')
@section('title', 'billing-details')
@section('content')

<h1>Billing Details</h1>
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

<section class="py-5">
  <div class="container">
    <h3 class="mb-4">Billing Details</h3>
    <form action="{{ route('billing.submit') }}" method="POST">
      @csrf
      <div class="row">
        <!-- Left: Billing Options -->
        <div class="col-lg-8">
          <div class="mb-3">
            <button type="button" class="btn btn-primary me-2">Bank Transfer</button>
            <button type="button" class="btn btn-outline-secondary">Cash On Delivery</button>
          </div>

          <input type="hidden" name="payment_method" id="payment_method" value="credit_card">

          <!-- Payment Methods Accordion -->
          <div class="accordion" id="paymentMethods">
            <div class="accordion-item mb-3">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#googlePay">
                  <img src="{{ asset('images/shopsc2/googlepaylogo.png') }}" style="width: 20px;" class="me-2"> Google Pay
                </button>
              </h2>
              <div id="googlePay" class="accordion-collapse collapse" data-bs-parent="#paymentMethods">
                <div class="accordion-body">
                  Payment with Google Pay enabled.
                </div>
              </div>
            </div>

            <div class="accordion-item mb-3">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#paypal">
                  <img src="{{ asset('images/shopsc2/paypallogo.png') }}" style="width: 20px;" class="me-2"> PayPal
                </button>
              </h2>
              <div id="paypal" class="accordion-collapse collapse" data-bs-parent="#paymentMethods">
                <div class="accordion-body">
                  Payment with PayPal enabled.
                </div>
              </div>
            </div>

            <!-- Credit Card Option -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#creditCard">
                  <img src="{{ asset('images/shopsc2/creditcardlogo.png') }}" style="width: 20px;" class="me-2"> Credit Card
                </button>
              </h2>
              <div id="creditCard" class="accordion-collapse collapse show" data-bs-parent="#paymentMethods">
                <div class="accordion-body">
                  <div class="mb-3">
                    <label>Account Holder Name</label>
                    <input type="text" name="account_holder_name" class="form-control" placeholder="Full name" required>
                  </div>
                  <div class="mb-3">
                    <label>Account Number</label>
                    <input type="text" name="account_number" class="form-control" placeholder="Card number" required>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label>Expiry Year</label>
                      <input type="text" name="expiry_year" class="form-control" placeholder="2024" required>
                    </div>
                    <div class="col-md-3 mb-3">
                      <label>Expiry Month</label>
                      <input type="text" name="expiry_month" class="form-control" placeholder="06" required>
                    </div>
                    <div class="col-md-3 mb-3">
                      <label>CVC</label>
                      <input type="text" name="cvc" class="form-control" placeholder="123" required>
                    </div>
                  </div>
                  <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                    <label class="form-check-label" for="termsCheck">
                      I agree to the <a href="#">terms & conditions</a>, <a href="#">privacy policy</a> & <a href="#">return policy</a>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Order Summary -->
        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">
              <h5 class="mb-3">Review & Place Order</h5>
              <ul class="list-group list-group-flush mb-3">
                @foreach($items as $item)
                <li class="list-group-item d-flex justify-content-between">
                  <div class="col-md-3">
                    <img src="{{ asset( path: $item->image) }}" class="img-fluid" alt="Product Image">
                  </div>
                  <span>{{ $item->name }}</span>
                  <strong>${{ number_format($item->price * $item->quantity, 2) }}</strong>
                </li>
                @endforeach
              </ul>
              <div class="d-flex justify-content-between">
                <span>Subtotal:</span> <span>${{ number_format($total, 2) }}</span>
              </div>
              <div class="d-flex justify-content-between">
                <span>GST Tax:</span> <span>$2.00</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>Shipping:</span> <span>(Free Delivery)</span>
              </div>
              <hr>
              <div class="d-flex justify-content-between fw-bold mb-3">
                <span>Total:</span> <span class="text-primary">${{ number_format($total + 2, 2) }}</span>
              </div>
              <button type="submit" class="btn btn-primary w-100">Place Order</button>
            </div>
          </div>
        </div>
      </div>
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

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Set payment_method input when a payment option is clicked
    document.querySelector('[data-bs-target="#googlePay"]').addEventListener('click', function() {
      document.getElementById('payment_method').value = 'google_pay';
    });

    document.querySelector('[data-bs-target="#paypal"]').addEventListener('click', function() {
      document.getElementById('payment_method').value = 'paypal';
    });

    document.querySelector('[data-bs-target="#creditCard"]').addEventListener('click', function() {
      document.getElementById('payment_method').value = 'credit_card';
    });
  });
</script>

@endsection