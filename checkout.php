<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'cart';
$pageTitle = 'Checkout';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-credit-card me-2"></i>Checkout</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= baseUrl() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= baseUrl('cart.php') ?>">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding" style="padding-top: 0;">
    <div class="container">
        <div id="checkoutEmpty" class="cart-empty" style="display: none;">
            <i class="bi bi-bag-x"></i>
            <h3>Your Cart is Empty</h3>
            <p>Please add items to your cart before checking out.</p>
            <a href="<?= baseUrl('products.php') ?>" class="btn-nova btn-primary-nova">
                <i class="bi bi-bag"></i> Browse Products
            </a>
        </div>

        <div id="orderSuccess" class="order-success" style="display: none;">
            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>
            <h2>Order Placed Successfully!</h2>
            <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">Thank you for your purchase. Your order has been received.</p>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Order ID: <strong id="orderId" style="color: var(--primary-light);">#0000</strong></p>
            <a href="<?= baseUrl() ?>" class="btn-nova btn-primary-nova">
                <i class="bi bi-house"></i> Back to Home
            </a>
        </div>

        <div id="checkoutForm">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="glass-card p-4">
                        <h4 class="mb-4"><i class="bi bi-person me-2" style="color: var(--primary-light);"></i>Customer Information</h4>
                        <form id="checkoutFormEl" class="nova-form needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="fullName" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="fullName" name="name" placeholder="John Doe" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+1 234 567 890">
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">City *</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="New York" required>
                                    <div class="invalid-feedback">Please enter your city.</div>
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label">Street Address *</label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="123 Main Street, Apt 4B" required>
                                    <div class="invalid-feedback">Please enter your address.</div>
                                </div>
                                <div class="col-md-4">
                                    <label for="zip" class="form-label">ZIP Code</label>
                                    <input type="text" class="form-control" id="zip" name="zip" placeholder="10001">
                                </div>
                            </div>

                            <hr style="border-color: var(--border-color); margin: 2rem 0;">

                            <h5 class="mb-3"><i class="bi bi-credit-card me-2" style="color: var(--primary-light);"></i>Payment (Demo)</h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="cardNumber" class="form-label">Card Number</label>
                                    <input type="text" class="form-control" id="cardNumber" placeholder="4242 4242 4242 4242" value="4242 4242 4242 4242" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="expiry" class="form-label">Expiry</label>
                                    <input type="text" class="form-control" id="expiry" placeholder="12/28" value="12/28" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" placeholder="123" value="123" readonly>
                                </div>
                                <div class="col-12">
                                    <small style="color: var(--text-muted);">
                                        <i class="bi bi-info-circle me-1"></i> This is a demo store — no real payment is processed.
                                    </small>
                                </div>
                            </div>

                            <button type="submit" class="btn-nova btn-primary-nova w-100 justify-content-center mt-4" id="placeOrderBtn">
                                <i class="bi bi-lock"></i> Place Order
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="checkout-summary">
                        <h4><i class="bi bi-receipt me-2"></i>Order Summary</h4>
                        <div id="checkoutItems">
                        </div>
                        <div class="summary-row" style="margin-top: 1rem;">
                            <span>Subtotal</span>
                            <span id="checkoutSubtotal">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span style="color: var(--success);">Free</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="checkoutTotal">$0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cart = getCart();
    
    if (cart.length === 0) {
        document.getElementById('checkoutEmpty').style.display = 'block';
        document.getElementById('checkoutForm').style.display = 'none';
        return;
    }

    renderCheckoutSummary(cart);

    document.getElementById('checkoutFormEl').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!this.checkValidity()) {
            this.classList.add('was-validated');
            return;
        }

        const btn = document.getElementById('placeOrderBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';

        const formData = {
            name: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value,
            city: document.getElementById('city').value,
            zip: document.getElementById('zip').value,
            total: getCartTotal(),
            items: getCart()
        };

        try {
            const response = await fetch('<?= baseUrl('api/place-order.php') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                clearCart();
                document.getElementById('checkoutForm').style.display = 'none';
                document.getElementById('orderId').textContent = '#' + String(result.orderId).padStart(4, '0');
                document.getElementById('orderSuccess').style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                showToast(result.message || 'Order failed. Please try again.', 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-lock"></i> Place Order';
            }
        } catch (err) {
            showToast('Network error. Please try again.', 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-lock"></i> Place Order';
        }
    });
});

function renderCheckoutSummary(cart) {
    const container = document.getElementById('checkoutItems');
    container.innerHTML = '';

    cart.forEach(item => {
        const div = document.createElement('div');
        div.className = 'checkout-item';
        div.innerHTML = `
            <img src="<?= baseUrl('assets/images/') ?>${item.image}" alt="${item.name}">
            <div class="item-info">
                <div class="item-name">${item.name}</div>
                <div class="item-qty">Qty: ${item.quantity}</div>
            </div>
            <div class="item-price">${formatPriceJS(item.price * item.quantity)}</div>
        `;
        container.appendChild(div);
    });

    const total = getCartTotal();
    document.getElementById('checkoutSubtotal').textContent = formatPriceJS(total);
    document.getElementById('checkoutTotal').textContent = formatPriceJS(total);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
