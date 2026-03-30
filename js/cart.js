
const CART_KEY = 'novatech_cart';

function getCart() {
    const cart = localStorage.getItem(CART_KEY);
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateCartBadge();
}

function addToCart(product) {
    const cart = getCart();
    const pid = parseInt(product.id);
    const existingIndex = cart.findIndex(item => parseInt(item.id) === pid);

    if (existingIndex > -1) {
        cart[existingIndex].quantity += 1;
    } else {
        cart.push({
            id: pid,
            name: product.name,
            price: parseFloat(product.price),
            image: product.image,
            category: product.category || '',
            quantity: 1
        });
    }

    saveCart(cart);
    showToast(`${product.name} added to cart!`);
    
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.classList.remove('bump');
        void badge.offsetWidth; // trigger reflow
        badge.classList.add('bump');
    }
}

function removeFromCart(productId) {
    let cart = getCart();
    const pid = parseInt(productId);
    cart = cart.filter(item => parseInt(item.id) !== pid);
    saveCart(cart);
    return cart;
}

function updateQuantity(productId, quantity) {
    const cart = getCart();
    const pid = parseInt(productId);
    const item = cart.find(i => parseInt(i.id) === pid);
    if (item) {
        item.quantity = Math.max(1, parseInt(quantity));
    }
    saveCart(cart);
    return cart;
}

function getCartCount() {
    const cart = getCart();
    return cart.reduce((total, item) => total + item.quantity, 0);
}

function getCartTotal() {
    const cart = getCart();
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

function clearCart() {
    localStorage.removeItem(CART_KEY);
    updateCartBadge();
}

function updateCartBadge() {
    const badge = document.getElementById('cartBadge');
    if (badge) {
        const count = getCartCount();
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    }
}

function showToast(message, type = 'success') {
    const existing = document.querySelector('.nova-toast');
    if (existing) existing.remove();

    const iconMap = {
        success: 'bi-check-circle-fill',
        error: 'bi-exclamation-circle-fill',
        info: 'bi-info-circle-fill'
    };

    const toast = document.createElement('div');
    toast.className = 'nova-toast';
    toast.innerHTML = `
        <i class="bi ${iconMap[type]} toast-icon" style="color: var(--${type === 'error' ? 'danger' : 'success'})"></i>
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
    `;

    document.body.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

document.addEventListener('DOMContentLoaded', () => {
    updateCartBadge();
});
