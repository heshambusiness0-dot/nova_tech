<?php
$adminPage = 'products';
$pageTitle = 'Products';

require_once __DIR__ . '/header.php';

$products = getProducts();
$categories = getCategories();

$msg = $_GET['msg'] ?? '';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p style="color: var(--text-muted); margin: 0;">
            <span style="color: var(--text-primary); font-weight: 600;"><?= count($products) ?></span> products total
        </p>
    </div>
    <a href="<?= baseUrl('admin/add-product.php') ?>" class="btn-nova btn-primary-nova btn-sm-nova">
        <i class="bi bi-plus-circle"></i> Add New Product
    </a>
</div>

<?php if ($msg === 'added'): ?>
<div class="admin-alert admin-alert-success">
    <i class="bi bi-check-circle-fill"></i> Product added successfully!
</div>
<?php elseif ($msg === 'updated'): ?>
<div class="admin-alert admin-alert-success">
    <i class="bi bi-check-circle-fill"></i> Product updated successfully!
</div>
<?php elseif ($msg === 'deleted'): ?>
<div class="admin-alert admin-alert-success">
    <i class="bi bi-check-circle-fill"></i> Product deleted successfully!
</div>
<?php endif; ?>

<div class="admin-panel">
    <div class="panel-body" style="padding: 0;">
        <?php if (empty($products)): ?>
        <div class="text-center py-5" style="color: var(--text-muted);">
            <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
            <h5 class="mt-3">No Products Yet</h5>
            <p>Start by adding your first product.</p>
            <a href="<?= baseUrl('admin/add-product.php') ?>" class="btn-nova btn-primary-nova btn-sm-nova mt-2">
                <i class="bi bi-plus-circle"></i> Add Product
            </a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <img src="<?= baseUrl('assets/images/' . $product['image']) ?>" 
                                 alt="<?= sanitize($product['name']) ?>"
                                 class="admin-product-thumb">
                        </td>
                        <td>
                            <div class="product-name-cell">
                                <span class="fw-semibold"><?= sanitize($product['name']) ?></span>
                                <span class="product-slug"><?= sanitize($product['slug']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="category-pill"><?= sanitize($product['category_name']) ?></span>
                        </td>
                        <td>
                            <span class="fw-semibold"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['old_price']): ?>
                            <br><small style="color: var(--text-muted); text-decoration: line-through;"><?= formatPrice($product['old_price']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product['stock'] > 10): ?>
                            <span style="color: var(--success);"><?= $product['stock'] ?></span>
                            <?php elseif ($product['stock'] > 0): ?>
                            <span style="color: var(--warning);"><?= $product['stock'] ?></span>
                            <?php else: ?>
                            <span style="color: var(--danger);">Out</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product['featured']): ?>
                            <i class="bi bi-star-fill" style="color: var(--warning);"></i>
                            <?php else: ?>
                            <i class="bi bi-star" style="color: var(--text-muted);"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?= baseUrl('admin/edit-product.php?id=' . $product['id']) ?>" 
                                   class="admin-action-btn admin-action-edit" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form method="POST" action="<?= baseUrl('admin/delete-product.php') ?>" 
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <button type="submit" class="admin-action-btn admin-action-delete" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
