<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'products';
$pageTitle = 'Shop';

$categoryFilter = isset($_GET['category']) ? $_GET['category'] : null;
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'default';

$products = getProducts($categoryFilter, $sortBy);
$categories = getCategories();
$activeCategory = $categoryFilter ? getCategory($categoryFilter) : null;

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><?= $activeCategory ? sanitize($activeCategory['name']) : 'All Products' ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= baseUrl() ?>">Home</a></li>
                <li class="breadcrumb-item active"><?= $activeCategory ? sanitize($activeCategory['name']) : 'Shop' ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding" style="padding-top: 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <div class="filter-group">
                        <h6>Categories</h6>
                        <a href="<?= baseUrl('products.php') ?>" 
                           class="filter-btn <?= !$categoryFilter ? 'active' : '' ?>">
                            All Products
                            <span class="count"><?= array_sum(array_column($categories, 'product_count')) ?></span>
                        </a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="<?= baseUrl('products.php?category=' . $cat['slug'] . ($sortBy !== 'default' ? '&sort=' . $sortBy : '')) ?>" 
                           class="filter-btn <?= $categoryFilter === $cat['slug'] ? 'active' : '' ?>">
                            <i class="bi <?= $cat['icon'] ?> me-2"></i><?= sanitize($cat['name']) ?>
                            <span class="count"><?= $cat['product_count'] ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="filter-group">
                        <h6>Sort By</h6>
                        <a href="<?= baseUrl('products.php?' . ($categoryFilter ? 'category=' . $categoryFilter . '&' : '') . 'sort=default') ?>" 
                           class="filter-btn <?= $sortBy === 'default' ? 'active' : '' ?>">
                            Newest First
                        </a>
                        <a href="<?= baseUrl('products.php?' . ($categoryFilter ? 'category=' . $categoryFilter . '&' : '') . 'sort=price_asc') ?>" 
                           class="filter-btn <?= $sortBy === 'price_asc' ? 'active' : '' ?>">
                            Price: Low to High
                        </a>
                        <a href="<?= baseUrl('products.php?' . ($categoryFilter ? 'category=' . $categoryFilter . '&' : '') . 'sort=price_desc') ?>" 
                           class="filter-btn <?= $sortBy === 'price_desc' ? 'active' : '' ?>">
                            Price: High to Low
                        </a>
                        <a href="<?= baseUrl('products.php?' . ($categoryFilter ? 'category=' . $categoryFilter . '&' : '') . 'sort=name') ?>" 
                           class="filter-btn <?= $sortBy === 'name' ? 'active' : '' ?>">
                            Name: A to Z
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p style="color: var(--text-muted); margin: 0;">
                        Showing <strong style="color: var(--text-primary);"><?= count($products) ?></strong> products
                    </p>
                </div>

                <?php if (empty($products)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-box-seam" style="font-size: 3rem; color: var(--text-muted);"></i>
                    <h4 class="mt-3">No products found</h4>
                    <p style="color: var(--text-secondary);">Try adjusting your filters</p>
                    <a href="<?= baseUrl('products.php') ?>" class="btn-nova btn-primary-nova mt-2">View All Products</a>
                </div>
                <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-lg-4 col-md-6 fade-in-up">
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
