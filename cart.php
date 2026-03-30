<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'cart';
$pageTitle = 'Shopping Cart';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-bag me-2"></i>Shopping Cart</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= baseUrl() ?>">Home</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding" style="padding-top: 0;">
    <div class="container">
        <div id="cartEmpty" class="cart-empty" style="display: none;">
            <i class="bi bi-bag-x"></i>
            <h3>Your Cart is Empty</h3>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="<?= baseUrl('products.php') ?>" class="btn-nova btn-primary-nova">
                <i class="bi bi-bag"></i> Start Shopping
            </a>
        </div>

        <div id="cartContent" style="display: none;">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartTableBody">
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= baseUrl('products.php') ?>" class="btn-nova btn-outline-nova btn-sm-nova">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                        <button class="btn-nova btn-danger-nova btn-sm-nova" onclick="handleClearCart()">
                            <i class="bi bi-trash"></i> Clear Cart
                        </button>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4><i class="bi bi-receipt me-2"></i>Order Summary</h4>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="cartSubtotal">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span id="cartShipping" style="color: var(--success);">Free</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="cartTotal">$0.00</span>
                        </div>
                        <a href="<?= baseUrl('checkout.php') ?>" class="btn-nova btn-primary-nova w-100 justify-content-center mt-3" id="checkoutBtn">
                            Proceed to Checkout <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    renderCart();
});

function renderCart() {
    const cart = getCart();
    const cartEmpty = document.getElementById('cartEmpty');
    const cartContent = document.getElementById('cartContent');
    const tbody = document.getElementById('cartTableBody');

    if (cart.length === 0) {
        cartEmpty.style.display = 'block';
        cartContent.style.display = 'none';
        return;
    }

    cartEmpty.style.display = 'none';
    cartContent.style.display = 'block';

    tbody.innerHTML = '';

    cart.forEach(item => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= baseUrl('assets/images/') ?>${item.image}" alt="${item.name}" class="cart-item-img">
                    <div>
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-category">${item.category}</div>
                    </div>
                </div>
            </td>
            <td>${formatPriceJS(item.price)}</td>
            <td>
                <div class="quantity-control">
                    <button type="button" onclick="handleQtyChange(${item.id}, ${item.quantity - 1})">−</button>
                    <input type="number" value="${item.quantity}" min="1" readonly>
                    <button type="button" onclick="handleQtyChange(${item.id}, ${item.quantity + 1})">+</button>
                </div>
            </td>
            <td style="font-weight: 600; color: var(--primary-light);">${formatPriceJS(item.price * item.quantity)}</td>
            <td>
                <button class="btn-nova btn-danger-nova btn-sm-nova" onclick="handleRemoveItem(${item.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });

    updateCartSummary(cart);
}

function handleQtyChange(productId, newQty) {
    if (newQty < 1) return;
    updateQuantity(productId, newQty);
    renderCart();
}

function handleRemoveItem(productId) {
    removeFromCart(productId);
    renderCart();
    showToast('Item removed from cart', 'info');
}

function handleClearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
        clearCart();
        renderCart();
        showToast('Cart cleared', 'info');
    }
}

function updateCartSummary(cart) {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('cartSubtotal').textContent = formatPriceJS(subtotal);
    document.getElementById('cartTotal').textContent = formatPriceJS(subtotal);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
