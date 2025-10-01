<!-- TOP BAR -->
<div class="bg-primary text-white py-2">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-phone"></i> +221 33 66 22
            &nbsp; | &nbsp;
            <i class="fas fa-envelope"></i> support@techcart.com
        </div>
        <div>
            <a href="#" class="text-white me-3"><i class="fas fa-truck"></i> Track Order</a>
            <a href="#" class="text-white me-3">$ Dollar (US)</a>
            <a href="#" class="text-white me-3">EN</a>
            <a href="#" class="text-white"><i class="fas fa-user-circle"></i></a>
        </div>
    </div>
</div>

<!-- HEADER -->

<header class="py-3 border-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">

        <!-- Brand Logo Only -->
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center">
            <img src="{{asset('images/logo.png')}}" alt="Logo" height="40" class="me-2">
            <span class="fw-bold">TechCart</span>
        </a>

        <!-- Layout Grid + Search Bar -->
        <div class="d-flex align-items-center w-50">
            <a href="#" class="me-2">
                <img src="{{asset('images/layout-grid.png')}}" alt="Grid Icon" height="40">
            </a>
            <div class="input-group w-100">
                <input type="text" class="form-control" placeholder="Search for keywords, Products">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- Icons -->
        <div class="d-flex align-items-center">
            <a href="{{ route('wishlist.index') }}" class="text-dark me-3"><i class="far fa-heart"></i></a>

            <a href="#" class="text-dark me-3" data-bs-toggle="modal" data-bs-target="#shoppingCartModal">
                <i class="fas fa-shopping-cart"></i> $3999.00
            </a>


            <!-- Profile Dropdown -->
            <div class="dropdown">
                <a href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('images/profile.jpg') }}" alt="User" class="rounded-circle" height="40">
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li>
                        <a href="{{ route('logout') }}" class="dropdown-item">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
    <div class="container">
        <ul class="navbar-nav flex-wrap">
            <li class="nav-item"><a href="#" class="nav-link fw-bold">All Categories</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold">Popular Search</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold">Computer Set</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold">Laptops & Tablets</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold">Phone & Accessories</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold">Printers</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold">Video, Audio & TV</a></li>
            <li class="nav-item"><a href="#" class="nav-link fw-bold text-primary">HOT DEALS</a></li>
        </ul>
    </div>
</nav>