@extends('layouts.app')
@section('title', 'Your Wishlist')

@section('content')
<!-- Breadcrumb Section -->
<div class="container-fluid bg-light py-2 mb-4">
    <div class="container d-flex align-items-center">
      <i class="bi bi-house-door-fill me-2"></i>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item"><a href="#">Wishlist</a></li>
         
        </ol>
      </nav>
    </div>
  </div>
<h3 class="mb-4">My Wishlist</h3>

@if ($wishlist && $wishlist->items->count())
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
  @foreach ($wishlist->items as $item)
  <div class="col">
    <div class="card border-0 shadow-sm h-100">
      <div class="bg-light p-3 position-relative">
        <span class="badge bg-dark text-white position-absolute top-0 start-0 m-2">Wishlisted</span>
        <!-- Remove from Wishlist Button -->
        <button class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 remove-wishlist"
          data-name="{{ $item->name }}"
          data-price="{{ $item->price }}"
          data-image="{{ $item->image }}"
          data-wishlist-id="{{ $wishlist->id }}">
          <i class="bi bi-heart-fill text-danger"></i>
        </button>
        <div class="d-flex justify-content-center">
          <img src="{{ asset($item->image) }}" alt="Product" class="img-fluid" style="max-height: 120px;">
        </div>
      </div>
      <div class="bg-white p-3 d-flex flex-column h-100">
        <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
        <p class="mb-1 text-primary fw-semibold">${{ $item->price }}</p>
        <div class="mt-auto">
          <!-- Add to Cart (Move to Cart + Remove from Wishlist) -->
          <!-- Move to Cart Button -->
          <button class="btn btn-sm btn-outline-primary move-to-cart"
            data-name="{{ $item->name }}"
            data-price="{{ $item->price }}"
            data-image="{{ $item->image }}"
            data-wishlist-id="{{ $wishlist->id }}">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@else
<p>You have no items in your wishlist.</p>
@endif


    <!-- Flash Sale Banner BELOW the product grid -->
    <div class="position-relative mt-n5" style="z-index: 2; margin-top: -100px;">
      <div class="rounded-4 p-4 position-relative overflow-hidden" style="background-color: rgba(0, 123, 255, 0.85); min-height: 280px;">
        <div class="row h-100 align-items-center text-white">
  
          <!-- Banner Left: Text and Timer -->
          <div class="col-md-6 d-flex flex-column justify-content-between">
            <div>
              <h5 class="fw-bold">Flash Sale</h5>
              <p>Don't miss out on our limited-time deals. Get your favorite items at unbeatable prices!</p>
            </div>
            <div class="d-flex gap-3 align-items-center mt-3">
              <div class="bg-white text-dark px-3 py-2 rounded text-center">
                <h6 class="mb-0">02</h6><small>Hours</small>
              </div>
              <div class="bg-white text-dark px-3 py-2 rounded text-center">
                <h6 class="mb-0">15</h6><small>Minutes</small>
              </div>
              <div class="bg-white text-dark px-3 py-2 rounded text-center">
                <h6 class="mb-0">42</h6><small>Seconds</small>
              </div>
            </div>
          </div>
  
          <!-- Banner Right: Two Cards in a Row -->
          <div class="col-md-6">
            <div class="row g-3">
              <!-- Banner Card 1 -->
              <div class="col-6">
                <div class="bg-white d-flex align-items-center rounded shadow-sm p-2 h-100 text-dark">
                  <img src="images/hotsale/hotsale1.png" alt="Product" style="height: 60px; width: 60px;" class="me-3">
                  <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">Smart Watch</h6>
                    <p class="mb-1 text-primary fw-semibold">$29.99</p>
                    <div class="progress mb-1" style="height: 5px;">
                      <div class="progress-bar bg-warning" style="width: 60%;"></div>
                    </div>
                    <small class="text-muted">Ends in 2 hours</small>
                  </div>
                </div>
              </div>
              <!-- Banner Card 2 -->
              <div class="col-6">
                <div class="bg-white d-flex align-items-center rounded shadow-sm p-2 h-100 text-dark">
                  <img src="images/hotsale/hotsale2.png" alt="Product" style="height: 60px; width: 60px;" class="me-3">
                  <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">Gaming Mouse</h6>
                    <p class="mb-1 text-primary fw-semibold">$19.99</p>
                    <div class="progress mb-1" style="height: 5px;">
                      <div class="progress-bar bg-warning" style="width: 80%;"></div>
                    </div>
                    <small class="text-muted">Ends in 1 hour</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
        </div>
  
        <!-- View More Link -->
        <a href="#" class="position-absolute bottom-0 end-0 m-3 text-decoration-none text-white fw-semibold">
          View More →
        </a>
      </div>
    </div>
  
  </div>
  <!-- Shop Container End -->
  
  
  <!-- Hot Sale Section -->
<section class="py-5 bg-white">
    <div class="container position-relative">
      <!-- Section Heading -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="position-relative">
          <img src="images/hotsale/hotsaleicon.png" alt="Hot Sale Background" class="position-absolute top-0 start-0" style="z-index: -1; width: 200px; height: auto;">
          <h3 class="mb-0 fw-bold">Hot Sale</h3>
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
                <img src="images/hotsale/hotsale1.png" alt="Product" class="img-fluid" style="max-height: 120px;">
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
                <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                <button class="btn btn-sm btn-light">
                  <i class="bi bi-heart"></i>
                </button>
              </div>
            </div>
  
          </div>
        </div>

        <div class="me-3" style="min-width: 250px;">
            <div class="card border-0 shadow-sm">
              
              <!-- Top Grey Section -->
              <div class="bg-light p-3 position-relative">
                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                <div class="d-flex justify-content-center">
                  <img src="images/hotsale/hotsale1.png" alt="Product" class="img-fluid" style="max-height: 120px;">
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
                  <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                  <button class="btn btn-sm btn-light">
                    <i class="bi bi-heart"></i>
                  </button>
                </div>
              </div>
    
            </div>
          </div>

          <div class="me-3" style="min-width: 250px;">
            <div class="card border-0 shadow-sm">
              
              <!-- Top Grey Section -->
              <div class="bg-light p-3 position-relative">
                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                <div class="d-flex justify-content-center">
                  <img src="images/hotsale/hotsale1.png" alt="Product" class="img-fluid" style="max-height: 120px;">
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
                  <button class="btn btn-sm btn-outline-primary">Add to Cart</button>
                  <button class="btn btn-sm btn-light">
                    <i class="bi bi-heart"></i>
                  </button>
                </div>
              </div>
    
            </div>
          </div>
  
        <!-- Repeat Product Card for more items -->
        <!-- ... -->
  
      </div>
    </div>
  </section>  
@endsection