<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'TechCart')</title>

    <!-- Only use one Bootstrap CSS (CDN or local) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Your custom styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @include('partials.header')

    <div class="container mt-4">
        @yield('content')
    </div>

    @include('partials.footer')

    @include('partials.shopping-cart-modal')

    <!-- Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery if needed -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add to Cart button handler
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const name = this.getAttribute('data-name');
                    const price = this.getAttribute('data-price');
                    const image = this.getAttribute('data-image');

                    fetch("{{ route('cart.add') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({
                                name,
                                price,
                                image
                            }),
                        })
                        .then(response => response.json())
                        .then(data => {
                            alert(data.message || 'Added to cart!');
                            // You can optionally reload cart modal data here
                        })
                        .catch(error => {
                            console.error('Error adding item to cart:', error);
                            alert('Something went wrong while adding to cart.');
                        });
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load cart data when modal opens
            const cartModal = document.getElementById('shoppingCartModal');
            cartModal.addEventListener('show.bs.modal', function() {
                fetchCartData();
            });

            function fetchCartData() {
                fetch("{{ route('cart.get') }}")
                    .then(response => response.json())
                    .then(data => {
                        const container = document.getElementById('cart-items-container');
                        const itemCount = document.getElementById('cart-item-count');
                        const cartTotal = document.getElementById('cart-total');

                        container.innerHTML = ''; // Clear previous contents

                        if (data.items.length === 0) {
                            container.innerHTML = '<p class="text-muted">Your cart is empty.</p>';
                            itemCount.textContent = 0;
                            cartTotal.textContent = '$0.00';
                            return;
                        }

                        let total = 0;
                        itemCount.textContent = data.items.length;

                        data.items.forEach(item => {
                            total += item.price * item.quantity;

                            const itemElement = document.createElement('div');
                            itemElement.classList.add('d-flex', 'align-items-center', 'mb-3', 'justify-content-between');
                            itemElement.innerHTML = `
        <div class="d-flex align-items-center">
            <img src="${item.image}" class="me-3" alt="${item.name}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
            <div>
                <div class="fw-semibold">${item.name}</div>
                <small class="text-muted">Qty: ${item.quantity}</small><br>
                <strong>$${(item.price * item.quantity).toFixed(2)}</strong>
            </div>
        </div>
        <button class="btn btn-sm btn-outline-danger delete-cart-item" data-id="${item.id}" title="Remove item">
            <i class="bi bi-trash"></i>
        </button>
    `;
                            container.appendChild(itemElement);
                        });

                        // Attach delete handlers after rendering
                        container.querySelectorAll('.delete-cart-item').forEach(button => {
                            button.addEventListener('click', function() {
                                const itemId = this.getAttribute('data-id');

                                fetch(`/cart/remove/${itemId}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        // Reload cart after deletion
                                        fetchCartData();
                                    })
                                    .catch(error => {
                                        console.error('Error deleting item:', error);
                                        alert('Failed to remove item from cart.');
                                    });
                            });
                        });



                        cartTotal.textContent = '$' + total.toFixed(2);
                    })
                    .catch(error => {
                        console.error('Error loading cart:', error);
                        document.getElementById('cart-items-container').innerHTML = '<p class="text-danger">Failed to load cart.</p>';
                    });
            }
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.wishlist-button').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const productId = this.dataset.id;
                    const productName = this.dataset.name;
                    const productImage = this.dataset.image;
                    const productPrice = this.dataset.price;

                    fetch("{{ route('wishlist.add') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                name: productName,
                                image: productImage,
                                price: productPrice
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Item added to wishlist!');
                            } else {
                                alert('Something went wrong.');
                            }
                        })
                        .catch(error => {
                            console.error("Error adding to wishlist:", error);
                        });
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Handle "Move to Cart" button
            $('.move-to-cart').on('click', function() {
                const name = $(this).data('name');
                const price = $(this).data('price');
                const image = $(this).data('image');
                const wishlistId = $(this).data('wishlist-id');

                $.ajax({
                    url: '{{ route("cart.add") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name,
                        price,
                        image
                    },
                    success: function() {
                        // Now remove from wishlist
                        $.ajax({
                            url: '{{ route("wishlist.remove") }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                name,
                                price,
                                image,
                                wishlist_id: wishlistId
                            },
                            success: function() {
                                location.reload(); // Refresh page to reflect removal
                            }
                        });
                    }
                });
            });

            // Handle "Remove from Wishlist" heart icon
            $('.remove-wishlist').on('click', function() {
                const name = $(this).data('name');
                const price = $(this).data('price');
                const image = $(this).data('image');
                const wishlistId = $(this).data('wishlist-id');

                $.ajax({
                    url: '{{ route("wishlist.remove") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name,
                        price,
                        image,
                        wishlist_id: wishlistId
                    },
                    success: function() {
                        location.reload(); // Refresh after removal
                    }
                });
            });
        });
    </script>




</body>

</html>