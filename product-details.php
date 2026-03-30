<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'products';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($productId);

if (!$product) {
    header('Location: ' . baseUrl('products.php'));
    exit;
}

$pageTitle = $product['name'];

$relatedProducts = getProducts($product['category_slug']);
$relatedProducts = array_filter($relatedProducts, fn($p) => $p['id'] !== $product['id']);
$relatedProducts = array_slice($relatedProducts, 0, 4);

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= baseUrl() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= baseUrl('products.php') ?>">Shop</a></li>
                <li class="breadcrumb-item"><a href="<?= baseUrl('products.php?category=' . $product['category_slug']) ?>"><?= sanitize($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= sanitize($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding" style="padding-top: 0;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6 fade-in-up">
                <div class="product-detail-img">
                    <img src="<?= baseUrl('assets/images/' . $product['image']) ?>" alt="<?= sanitize($product['name']) ?>">
                </div>
            </div>

            <div class="col-lg-6 fade-in-up">
                <div class="product-detail-info">
                    <span class="product-category-badge"><?= sanitize($product['category_name']) ?></span>
                    <h1 class="product-name"><?= sanitize($product['name']) ?></h1>
                    
                    <div class="product-price-wrap">
                        <span class="price-big"><?= formatPrice($product['price']) ?></span>
                        <?php if ($product['old_price']): ?>
                        <span class="price-old-big"><?= formatPrice($product['old_price']) ?></span>
                        <span class="discount-badge" style="font-size: 0.85rem; padding: 0.3rem 0.8rem;">
                            Save <?= formatPrice($product['old_price'] - $product['price']) ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <p class="product-description"><?= nl2br(sanitize($product['description'])) ?></p>

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <?php if ($product['stock'] > 0): ?>
                        <i class="bi bi-check-circle-fill" style="color: var(--success);"></i>
                        <span style="color: var(--success); font-weight: 500;">In Stock</span>
                        <span style="color: var(--text-muted); font-size: 0.85rem;">(<?= $product['stock'] ?> available)</span>
                        <?php else: ?>
                        <i class="bi bi-x-circle-fill" style="color: var(--danger);"></i>
                        <span style="color: var(--danger); font-weight: 500;">Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="quantity-control" id="detailQtyControl">
                            <button type="button" onclick="changeDetailQty(-1)">−</button>
                            <input type="number" id="detailQty" value="1" min="1" max="<?= $product['stock'] ?>" readonly>
                            <button type="button" onclick="changeDetailQty(1)">+</button>
                        </div>
                        <button class="btn-nova btn-primary-nova" id="addToCartDetailBtn"
                                onclick="addToCartDetail()">
                            <i class="bi bi-bag-plus"></i> Add to Cart
                        </button>
                    </div>

                    <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:rgba(108,92,231,0.1);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-truck" style="color: var(--primary-light);"></i>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem;">Free Shipping</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">Delivery within 3-5 business days</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:rgba(108,92,231,0.1);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-arrow-return-left" style="color: var(--primary-light);"></i>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem;">30-Day Returns</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">Hassle-free return policy</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:rgba(108,92,231,0.1);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-shield-check" style="color: var(--primary-light);"></i>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem;">2-Year Warranty</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">Full manufacturer coverage</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($relatedProducts)): ?>
<section class="section-padding" style="background: var(--bg-surface);">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>You May Also Like</h2>
            <p>Similar products from <?= sanitize($product['category_name']) ?></p>
        </div>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $related): ?>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="nova-card">
                    <div class="card-img-wrapper">
                        <img src="<?= baseUrl('assets/images/' . $related['image']) ?>" alt="<?= sanitize($related['name']) ?>">
                    </div>
                    <div class="card-body">
                        <span class="card-category"><?= sanitize($related['category_name']) ?></span>
                        <h5 class="card-title">
                            <a href="<?= baseUrl('product-details.php?id=' . $related['id']) ?>"><?= sanitize($related['name']) ?></a>
                        </h5>
                        <div class="card-price">
                            <span class="price-current"><?= formatPrice($related['price']) ?></span>
                            <?php if ($related['old_price']): ?>
                            <span class="price-old"><?= formatPrice($related['old_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="card-actions">
                            <button class="btn-add-cart" 
                                    onclick="addToCart({id:<?= $related['id'] ?>, name:'<?= addslashes($related['name']) ?>', price:<?= $related['price'] ?>, image:'<?= $related['image'] ?>', category:'<?= addslashes($related['category_name']) ?>'})">
                                <i class="bi bi-bag-plus"></i> Add to Cart
                            </button>
                            <a href="<?= baseUrl('product-details.php?id=' . $related['id']) ?>" class="btn-view">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function changeDetailQty(delta) {
    const input = document.getElementById('detailQty');
    let val = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}

function addToCartDetail() {
    const qty = parseInt(document.getElementById('detailQty').value);
    const product = {
        id: <?= $product['id'] ?>,
        name: '<?= addslashes($product['name']) ?>',
        price: <?= $product['price'] ?>,
        image: '<?= $product['image'] ?>',
        category: '<?= addslashes($product['category_name']) ?>'
    };

    const cart = getCart();
    const existing = cart.find(item => item.id === product.id);

    if (existing) {
        existing.quantity += qty;
    } else {
        product.quantity = qty;
        cart.push(product);
    }

    saveCart(cart);
    showToast(`${product.name} (×${qty}) added to cart!`);

    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.classList.remove('bump');
        void badge.offsetWidth;
        badge.classList.add('bump');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
