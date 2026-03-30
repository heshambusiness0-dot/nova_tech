<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'home';
$pageTitle = 'Home';

$featuredProducts = getFeaturedProducts(4);
$categories = getCategories();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge fade-in-up">
                        <i class="bi bi-lightning-charge-fill"></i>
                        New Arrivals 2025
                    </div>
                    <h1 class="hero-title fade-in-up">
                        Next-Gen Tech<br>
                        <span class="gradient-text">At Your Fingertips</span>
                    </h1>
                    <p class="hero-description fade-in-up">
                        Discover premium electronics engineered for the future. 
                        From ultra-thin laptops to immersive audio — explore innovation that inspires.
                    </p>
                    <div class="hero-cta fade-in-up">
                        <a href="<?= baseUrl('products.php') ?>" class="btn-nova btn-primary-nova">
                            <i class="bi bi-bag"></i> Shop Now
                        </a>
                        <a href="<?= baseUrl('about.php') ?>" class="btn-nova btn-outline-nova">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="hero-stats fade-in-up">
                        <div class="stat">
                            <h3>200+</h3>
                            <p>Premium Products</p>
                        </div>
                        <div class="stat">
                            <h3>15K+</h3>
                            <p>Happy Customers</p>
                        </div>
                        <div class="stat">
                            <h3>4.9</h3>
                            <p>Average Rating</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual fade-in-up">
                    <div class="hero-image-wrapper">
                        <img src="<?= baseUrl('assets/images/hero-banner.svg') ?>" alt="NovaTech Premium Gadgets" 
                             style="border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                        
                        <div class="hero-float-card card-1">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-truck text-accent" style="color: var(--accent); font-size: 1.2rem;"></i>
                                <div>
                                    <div style="font-weight: 600; font-size: 0.85rem;">Free Shipping</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">On orders $50+</div>
                                </div>
                            </div>
                        </div>
                        <div class="hero-float-card card-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check" style="color: var(--success); font-size: 1.2rem;"></i>
                                <div>
                                    <div style="font-weight: 600; font-size: 0.85rem;">2-Year Warranty</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Full coverage</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>Shop by Category</h2>
            <p>Find exactly what you need from our curated collections</p>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <a href="<?= baseUrl('products.php?category=' . $cat['slug']) ?>" style="text-decoration:none; color:inherit;">
                    <div class="category-card">
                        <div class="cat-icon">
                            <i class="bi <?= $cat['icon'] ?>"></i>
                        </div>
                        <h5><?= sanitize($cat['name']) ?></h5>
                        <p><?= $cat['product_count'] ?> Products</p>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--bg-surface);">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>Featured Products</h2>
            <p>Hand-picked selections of our finest tech</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="nova-card">
                    <div class="card-img-wrapper">
                        <img src="<?= baseUrl('assets/images/' . $product['image']) ?>" alt="<?= sanitize($product['name']) ?>">
                        <?php if ($product['old_price']): ?>
                        <span class="discount-badge" style="position:absolute; top:12px; right:12px;">
                            -<?= round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) ?>%
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <span class="card-category"><?= sanitize($product['category_name']) ?></span>
                        <h5 class="card-title">
                            <a href="<?= baseUrl('product-details.php?id=' . $product['id']) ?>"><?= sanitize($product['name']) ?></a>
                        </h5>
                        <div class="card-price">
                            <span class="price-current"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['old_price']): ?>
                            <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="card-actions">
                            <button class="btn-add-cart" 
                                    onclick="addToCart({id:<?= $product['id'] ?>, name:'<?= addslashes($product['name']) ?>', price:<?= $product['price'] ?>, image:'<?= $product['image'] ?>', category:'<?= addslashes($product['category_name']) ?>'})">
                                <i class="bi bi-bag-plus"></i> Add to Cart
                            </button>
                            <a href="<?= baseUrl('product-details.php?id=' . $product['id']) ?>" class="btn-view">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4 fade-in-up">
            <a href="<?= baseUrl('products.php') ?>" class="btn-nova btn-outline-nova">
                View All Products <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-title fade-in-up">
            <h2>Why Choose NovaTech</h2>
            <p>We're committed to providing the best shopping experience</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h5>Free Shipping</h5>
                    <p>Free delivery on all orders over $50. Fast and reliable worldwide shipping.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Secure Payments</h5>
                    <p>Your data is protected with industry-standard encryption and secure checkout.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-arrow-return-left"></i>
                    </div>
                    <h5>Easy Returns</h5>
                    <p>30-day hassle-free return policy. No questions asked on eligible products.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p>Our expert team is always ready to help you via chat, email, or phone.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--bg-surface);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center fade-in-up">
                <div class="newsletter-box" style="padding: 3rem;">
                    <h3 class="mb-2">Get Exclusive Deals</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Subscribe to our newsletter and get 10% off your first order</p>
                    <div class="input-group" style="max-width: 450px; margin: 0 auto;">
                        <input type="email" class="form-control" placeholder="Enter your email address" style="background: var(--bg-input); border: 1px solid var(--border-color); color: var(--text-primary);">
                        <button class="btn btn-nova btn-primary-nova" type="button" style="border-radius: 0 var(--radius-sm) var(--radius-sm) 0;">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
