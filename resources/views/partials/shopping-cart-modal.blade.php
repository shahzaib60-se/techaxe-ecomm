<!-- Shopping Cart Modal -->
<div class="modal fade" id="shoppingCartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-end">
        <div class="modal-content rounded-4 p-4 shadow-lg" style="width: 400px; font-family: 'Segoe UI', sans-serif;">

            <!-- Modal Header -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Shopping Cart (<span id="cart-item-count">0</span>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Cart Items Container -->
            <div id="cart-items-container">
                <p class="text-muted">Loading...</p>
            </div>

            <!-- Cart Footer -->
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong>Cart Total</strong>
                    <strong class="text-primary fs-5" id="cart-total">$0.00</strong>
                </div>
                <button class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-cart me-2"></i>Go to cart
                </button>
                @php
                $checkoutUrl = route('checkout.shipping');
                @endphp

                <button onclick="window.location.href='{{ $checkoutUrl }}'" class="btn btn-primary w-100">
                    Proceed to checkout <i class="bi bi-arrow-right ms-2"></i>
                </button>


            </div>
        </div>
    </div>
</div>