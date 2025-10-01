@extends('layouts.app')

@section('title', 'Home')

@section('content')
<h1>Welcome to TechCart!</h1>
<p>Explore our latest tech products now.</p>

 <!-- HERO BANNER -->
    <section class="hero-banner bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Text Column -->
                <div class="col-md-6">
                    <h1 class="fw-bold">Hands On</h1>
                    <h3>Samsung M53 4GB | 64GB</h3>
                    <p>Sale up to <strong>10% OFF</strong><br>Free shipping on all your order.</p>
                    <a href="#" class="btn btn-dark mt-3">Shop Now</a>
                </div>

                <!-- Image Column -->
                <div class="col-md-6 d-flex justify-content-center">
                    <div class="hero-phone-wrapper">
                        <img src="images/arrow.png" alt="Arrow" class="arrow-img">
                        <img src="images/price-badge.png" alt="Price Badge" class="price-badge">
                        <img src="images/hero-phone.png" alt="Hero Phone" class="img-fluid hero-phone">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Categories -->
    <!-- Categories Section -->
    <section class="py-5 bg-light">
        <div class="container position-relative">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0 fw-bold">Categories</h3>
                <div>
                    <button class="btn btn-outline-secondary btn-sm me-2" id="categoryLeft">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" id="categoryRight">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Scrollable Categories -->
            <div class="d-flex overflow-auto pb-3" id="categoryScroll" style="scroll-behavior: smooth;">
                <!-- Category Card -->
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/mobile-phone.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Plumber</h6>
                    </div>
                </div>
                <!-- Repeat for other categories -->
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/smart-home.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Electrician</h6>
                    </div>
                </div>
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/gaming.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Painter</h6>
                    </div>
                </div>
                <!-- Add more cards as needed -->
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/watches.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Electrician</h6>
                    </div>
                </div>
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/laptop.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Electrician</h6>
                    </div>
                </div>
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/mobile-access.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Electrician</h6>
                    </div>
                </div>
                <div class="card text-center me-3 shadow-sm" style="min-width: 150px; border-radius: 15px;">
                    <div class="card-body">
                        <img src="images/categories/printers.png" alt="Icon" class="mb-2"
                            style="width: 50px; height: 50px; object-fit: contain;">
                        <h6 class="card-title mb-0">Electrician</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Popular Products Section -->
<section class="py-5">
    <div class="container position-relative">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 fw-bold">Popular Products</h3>
        <div>
          <button class="btn btn-outline-secondary btn-sm me-2" id="productLeft">
            <i class="bi bi-arrow-left"></i>
          </button>
          <button class="btn btn-outline-secondary btn-sm" id="productRight">
            <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </div>
  
      <!-- Scrollable Product Cards -->
      <div class="d-flex overflow-auto pb-3" id="productScroll" style="scroll-behavior: smooth;">
        <!-- Product Card -->
        <div class="card me-3 shadow-sm border-0" style="min-width: 200px; border-radius: 15px;">
          <img src="images/popularproducts/joystick.png" class="card-img-top rounded-top" alt="Product 1" style="height: 150px; object-fit: cover;">
          <div class="card-body">
            <h6 class="card-title fw-semibold mb-1">Wrench Tool Set</h6>
            <p class="text-muted mb-0">$29.99</p>
          </div>
        </div>
  
        <!-- Repeat Product Cards -->
        <div class="card me-3 shadow-sm border-0" style="min-width: 200px; border-radius: 15px;">
          <img src="images/popularproducts/headphones.png" class="card-img-top rounded-top" alt="Product 2" style="height: 150px; object-fit: cover;">
          <div class="card-body">
            <h6 class="card-title fw-semibold mb-1">LED Work Light</h6>
            <p class="text-muted mb-0">$14.99</p>
          </div>
        </div>
  
        <div class="card me-3 shadow-sm border-0" style="min-width: 200px; border-radius: 15px;">
          <img src="images/popularproducts/realme-nozaro.png" class="card-img-top rounded-top" alt="Product 3" style="height: 150px; object-fit: cover;">
          <div class="card-body">
            <h6 class="card-title fw-semibold mb-1">Electric Drill</h6>
            <p class="text-muted mb-0">$49.99</p>
          </div>
        </div>
  
        <!-- Add more cards as needed -->
      </div>
    </div>
  </section>
  

    <!-- Top Mobile Brands Section -->
<section class="py-5 bg-light">
    <div class="container position-relative">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 fw-bold">Top Mobile Brands</h3>
        <div>
          <button class="btn btn-outline-secondary btn-sm me-2" id="brandLeft">
            <i class="bi bi-arrow-left"></i>
          </button>
          <button class="btn btn-outline-secondary btn-sm" id="brandRight">
            <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </div>
  
      <!-- Scrollable Brand Cards -->
      <div class="d-flex overflow-auto pb-3" id="brandScroll" style="scroll-behavior: smooth;">
        <!-- Brand Card -->
        <div class="card me-3 d-flex align-items-center justify-content-center border-0 shadow-sm bg-white" style="min-width: 120px; height: 120px; border-radius: 15px;">
          <img src="images/mobilebrands/brand1.png" alt="Samsung" style="width: 120px; height: 120px;">
        </div>
  
        <div class="card me-3 d-flex align-items-center justify-content-center border-0 shadow-sm bg-white" style="min-width: 120px; height: 120px; border-radius: 15px;">
          <img src="images/mobilebrands/brand2.png" alt="Apple" style="width: 120px; height: 120px;">
        </div>
  
        <div class="card me-3 d-flex align-items-center justify-content-center border-0 shadow-sm bg-white" style="min-width: 120px; height: 120px; border-radius: 15px;">
          <img src="images/mobilebrands/brand3.png" alt="Oppo" style="width: 120px; height: 120px;">
        </div>
  
        <div class="card me-3 d-flex align-items-center justify-content-center border-0 shadow-sm bg-white" style="min-width: 120px; height: 120px; border-radius: 15px;">
          <img src="images/mobilebrands/brand2.png" alt="Xiaomi" style="width: 120px; height: 120px;">
        </div>
  
        <!-- Add more brand cards as needed -->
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
                            <img src="{{ asset('images/hotsale/hotsale1.png') }}" alt="Product" class="img-fluid" style="max-height: 120px;">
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
                                data-image="{{ asset('images/hotsale/hotsale1.png') }}">
                                Add to Cart
                            </button>
                            <button class="btn btn-sm btn-light wishlist-button"
                                data-name="Wireless Headphones"
                                data-image="{{ asset('images/hotsale/hotsale1.png') }}"
                                data-price="49.99">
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
                            <img src="{{ asset('images/categories/printers.png') }}" alt="Product" class="img-fluid" style="max-height: 120px;">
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
                        <h6 class="fw-bold mb-1">printer</h6>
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

 <!-- iPhone 14 Promo Section -->
<section class="py-5">
    <div class="container">
      <div class="bg-dark text-white rounded-4 p-4 position-relative overflow-hidden" style="background-color: #1a1a1a;">
        <div class="row align-items-center">
          
          <!-- Left iPhone Image -->
          <div class="col-md-3 d-none d-md-block">
            <img src="images/promocard/promo-left.png" alt="iPhone Left" class="img-fluid" style="max-height: 250px;">
          </div>
  
          <!-- Center Content -->
          <div class="col-md-6 text-center">
            <p class="mb-1 text-uppercase text-secondary" style="font-size: 14px;">Upgrade your phone this summer</p>
            <h2 class="fw-bold text-white mb-3" style="font-size: 28px;">iPhone 14 Pro Max</h2>
            
            <!-- Timer -->
            <div class="d-flex justify-content-center gap-3 mb-4" id="promo-timer">
              <div class="text-center">
                <div class="bg-secondary text-white rounded-3 px-3 py-2 fw-bold fs-5" id="days">00</div>
                <small class="text-light">Days</small>
              </div>
              <div class="text-center">
                <div class="bg-secondary text-white rounded-3 px-3 py-2 fw-bold fs-5" id="hours">00</div>
                <small class="text-light">Hours</small>
              </div>
              <div class="text-center">
                <div class="bg-secondary text-white rounded-3 px-3 py-2 fw-bold fs-5" id="minutes">00</div>
                <small class="text-light">Minutes</small>
              </div>
              <div class="text-center">
                <div class="bg-secondary text-white rounded-3 px-3 py-2 fw-bold fs-5" id="seconds">00</div>
                <small class="text-light">Seconds</small>
              </div>
            </div>
  
            <!-- Shop Now Button -->
            <a href="#" class="btn btn-warning px-4 py-2 fw-semibold">Shop Now</a>
          </div>
  
          <!-- Right iPhone Image -->
          <div class="col-md-3 d-none d-md-block text-end">
            <img src="images/promocard/promo-right.png" alt="iPhone Right" class="img-fluid" style="max-height: 250px;">
          </div>
  
        </div>
      </div>
    </div>
  </section>
  

   <!-- Best Deals This Week Section -->
<section class="py-5">
    <div class="container">
      <!-- Section Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Best Deals This Week</h4>
        <a href="#" class="text-decoration-none text-primary fw-semibold">
          View All <i class="bi bi-arrow-right"></i>
        </a>
      </div>
  
      <!-- Cards Grid -->
      <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-6">
          <div class="d-flex bg-light rounded-3 overflow-hidden shadow-sm">
            <!-- Image -->
            <div class="p-3 d-flex align-items-center justify-content-center bg-secondary-subtle" style="width: 40%;">
              <img src="images/bestdeals/bestdeal1.png" alt="Product 1" class="img-fluid" style="max-height: 100px;">
            </div>
            <!-- Details -->
            <div class="p-3 bg-white w-100">
              <h6 class="mb-2 fw-semibold text-dark">Wireless Noise Cancelling Headphones</h6>
              <p class="mb-2 fw-bold text-primary">$149.99</p>
              <div class="d-flex align-items-center">
                <div class="text-warning me-2">
                  ★★★★☆
                </div>
                <small class="text-muted">(120 reviews)</small>
              </div>
            </div>
          </div>
        </div>
  
        <!-- Card 2 -->
        <div class="col-md-6">
          <div class="d-flex bg-light rounded-3 overflow-hidden shadow-sm">
            <div class="p-3 d-flex align-items-center justify-content-center bg-secondary-subtle" style="width: 40%;">
              <img src="images/bestdeals/bestdeal2.png" alt="Product 2" class="img-fluid" style="max-height: 100px;">
            </div>
            <div class="p-3 bg-white w-100">
              <h6 class="mb-2 fw-semibold text-dark">Smart Fitness Band with OLED Display</h6>
              <p class="mb-2 fw-bold text-primary">$39.99</p>
              <div class="d-flex align-items-center">
                <div class="text-warning me-2">
                  ★★★★☆
                </div>
                <small class="text-muted">(80 reviews)</small>
              </div>
            </div>
          </div>
        </div>
  
        <!-- Repeat for more cards as needed -->
        <div class="col-md-6">
            <div class="d-flex bg-light rounded-3 overflow-hidden shadow-sm">
              <div class="p-3 d-flex align-items-center justify-content-center bg-secondary-subtle" style="width: 40%;">
                <img src="images/bestdeals/bestdeal3.png" alt="Product 2" class="img-fluid" style="max-height: 100px;">
              </div>
              <div class="p-3 bg-white w-100">
                <h6 class="mb-2 fw-semibold text-dark">Smart Fitness Band with OLED Display</h6>
                <p class="mb-2 fw-bold text-primary">$39.99</p>
                <div class="d-flex align-items-center">
                  <div class="text-warning me-2">
                    ★★★★☆
                  </div>
                  <small class="text-muted">(80 reviews)</small>
                </div>
              </div>
            </div>
          </div>
         
          <div class="col-md-6">
            <div class="d-flex bg-light rounded-3 overflow-hidden shadow-sm">
              <div class="p-3 d-flex align-items-center justify-content-center bg-secondary-subtle" style="width: 40%;">
                <img src="images/bestdeals/bestdeal4.png" alt="Product 2" class="img-fluid" style="max-height: 100px;">
              </div>
              <div class="p-3 bg-white w-100">
                <h6 class="mb-2 fw-semibold text-dark">Smart Fitness Band with OLED Display</h6>
                <p class="mb-2 fw-bold text-primary">$39.99</p>
                <div class="d-flex align-items-center">
                  <div class="text-warning me-2">
                    ★★★★☆
                  </div>
                  <small class="text-muted">(80 reviews)</small>
                </div>
              </div>
            </div>
          </div>

      </div>
    </div>
  </section>
  
  

    <!-- Three Banner Cards -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <img src="images/threebanners/bannar1.png" class="img-fluid mb-3" alt="Upgrade">
                        <h5>Upgrade Your Phone</h5>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <img src="images/threebanners/bannar2.png" class="img-fluid mb-3" alt="Stay Connected">
                        <h5>Stay Connected</h5>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <img src="images/threebanners/bannar3.png" class="img-fluid mb-3" alt="Feel the Beats">
                        <h5>Feel the Beats</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <i class="bi bi-truck fs-2 text-primary"></i>
                    <h6>Free Shipping</h6>
                </div>
                <div class="col-md-3 mb-3">
                    <i class="bi bi-shield-check fs-2 text-primary"></i>
                    <h6>Secure Payment</h6>
                </div>
                <div class="col-md-3 mb-3">
                    <i class="bi bi-headset fs-2 text-primary"></i>
                    <h6>24/7 Support</h6>
                </div>
                <div class="col-md-3 mb-3">
                    <i class="bi bi-arrow-repeat fs-2 text-primary"></i>
                    <h6>Easy Returns</h6>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News and Blogs Section -->
<section class="py-5">
  <div class="container">
    <!-- Section Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold mb-0">Latest News & Blogs</h4>
      <a href="#" class="text-decoration-none text-primary fw-semibold">
        View All <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <!-- Blog Cards Row -->
    <div class="row g-4">
      <!-- Blog Card -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="position-relative">
            <img src="images/latestnews/blog1.png" class="card-img-top" alt="Blog Image">
            <!-- Date Box -->
            <div class="position-absolute bottom-0 start-0 m-3 bg-white px-3 py-1 rounded-pill shadow-sm">
              <small class="text-muted fw-medium">12 Apr, 2025</small>
            </div>
          </div>
          <div class="card-body">
            <span class="badge bg-light text-primary fw-semibold mb-2">Technology</span>
            <h6 class="card-title fw-bold text-dark mb-2">5 Tips to Maximize Your Smartphone Battery</h6>
            <p class="card-text text-muted small mb-3">
              Discover smart and practical ways to extend your smartphone’s battery life throughout the day.
            </p>
            <a href="#" class="text-decoration-none text-primary fw-medium">
              Read More <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Blog Card 2 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="position-relative">
            <img src="images/latestnews/blog2.png" class="card-img-top" alt="Blog Image">
            <div class="position-absolute bottom-0 start-0 m-3 bg-white px-3 py-1 rounded-pill shadow-sm">
              <small class="text-muted fw-medium">09 Apr, 2025</small>
            </div>
          </div>
          <div class="card-body">
            <span class="badge bg-light text-primary fw-semibold mb-2">Gadgets</span>
            <h6 class="card-title fw-bold text-dark mb-2">Top 10 Must-Have Accessories in 2025</h6>
            <p class="card-text text-muted small mb-3">
              Explore trending gadget accessories that are making tech lovers excited this year.
            </p>
            <a href="#" class="text-decoration-none text-primary fw-medium">
              Read More <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Blog Card 3 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="position-relative">
            <img src="images/latestnews/blog3.png" class="card-img-top" alt="Blog Image">
            <div class="position-absolute bottom-0 start-0 m-3 bg-white px-3 py-1 rounded-pill shadow-sm">
              <small class="text-muted fw-medium">03 Apr, 2025</small>
            </div>
          </div>
          <div class="card-body">
            <span class="badge bg-light text-primary fw-semibold mb-2">Mobile</span>
            <h6 class="card-title fw-bold text-dark mb-2">How to Pick the Right Phone in 2025</h6>
            <p class="card-text text-muted small mb-3">
              Choosing the right smartphone made easy with our expert-backed guide to features and pricing.
            </p>
            <a href="#" class="text-decoration-none text-primary fw-medium">
              Read More <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection