@extends('layouts.account')

@section('title', 'Sign Up')
@section('content')

<!-- Breadcrumb Section -->
<div class="container-fluid bg-light py-2">
    <div class="container d-flex align-items-center">
        <i class="bi bi-house-door-fill me-2"></i>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Sign Up</a></li>

            </ol>
        </nav>
    </div>
</div>

<!-- ACCOUNT SECTION -->
<section class="mt-5 mb-5 d-flex align-items-center justify-content-center" style="background-color: #f8f9fa;">
    <div class="container bg-white rounded-4 shadow-lg p-0" style="max-width: 1000px;">
        <div class="row g-0 align-items-stretch">
            <!-- Left Image -->
            <div class="col-md-6 d-flex">
                <img src="images/accountscreens/signupimage.png" alt="Shopping Lady" class="img-fluid w-100 h-100 object-fit-cover rounded-start">
            </div>

            <!-- Right Form -->
            <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                <div class="text-center mb-4">
                    <img src="images/logo.png" alt="Logo" height="40" class="mb-2">
                    <h4 class="fw-bold">Create a new Account</h4>
                    <p class="text-muted small">Log in to access exclusive deals, track orders, and enjoy a seamless shopping experience.</p>
                </div>

                <!-- Register Form -->
                <form method="POST" action="{{ route('register.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your full name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email address" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                            <button type="button" class="btn btn-outline-secondary">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                            <button type="button" class="btn btn-outline-secondary">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Sign Up</button>
                </form>

            </div>
        </div>
    </div>
</section>


@endsection