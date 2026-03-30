<?php
$adminPage = 'products';
$pageTitle = 'Edit Product';

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($productId);

if (!$product) {
    header('Location: ' . baseUrl('admin/products.php'));
    exit;
}

$categories = getCategories();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $slug        = trim($_POST['slug'] ?? '');
    $categoryId  = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $oldPrice    = trim($_POST['old_price'] ?? '');
    $stock       = (int)($_POST['stock'] ?? 100);
    $featured    = isset($_POST['featured']) ? 1 : 0;

    if (empty($name) || empty($slug) || $categoryId === 0 || $price <= 0) {
        $error = 'Please fill in all required fields.';
    } else {
        $imageName = $product['image']; // Keep existing image by default
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload($_FILES['image']);
            if ($uploadResult['success']) {
                $imageName = $uploadResult['filename'];
            } else {
                $error = $uploadResult['message'];
            }
        }

        if (empty($error)) {
            $updated = updateProduct($productId, [
                'name'        => $name,
                'slug'        => $slug,
                'category_id' => $categoryId,
                'description' => $description,
                'price'       => $price,
                'old_price'   => $oldPrice,
                'image'       => $imageName,
                'featured'    => $featured,
                'stock'       => $stock
            ]);

            if ($updated) {
                header('Location: ' . baseUrl('admin/products.php?msg=updated'));
                exit;
            } else {
                $error = 'Failed to update product. The slug may already be in use.';
            }
        }
    }
}

$formData = [
    'name'        => $_POST['name'] ?? $product['name'],
    'slug'        => $_POST['slug'] ?? $product['slug'],
    'category_id' => $_POST['category_id'] ?? $product['category_id'],
    'description' => $_POST['description'] ?? $product['description'],
    'price'       => $_POST['price'] ?? $product['price'],
    'old_price'   => $_POST['old_price'] ?? $product['old_price'],
    'stock'       => $_POST['stock'] ?? $product['stock'],
    'featured'    => isset($_POST['featured']) ? true : ($product['featured'] ? true : false),
];

require_once __DIR__ . '/header.php';
?>

<nav class="mb-4">
    <a href="<?= baseUrl('admin/products.php') ?>" class="admin-back-link">
        <i class="bi bi-arrow-left"></i> Back to Products
    </a>
</nav>

<?php if ($error): ?>
<div class="admin-alert admin-alert-danger">
    <i class="bi bi-exclamation-triangle-fill"></i> <?= sanitize($error) ?>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <div class="admin-panel">
                <div class="panel-header">
                    <h6><i class="bi bi-info-circle me-2"></i>Product Information</h6>
                </div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="productName" class="form-label">Product Name <span class="required">*</span></label>
                            <input type="text" class="form-control" id="productName" name="name" 
                                   value="<?= sanitize($formData['name']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="productSlug" class="form-label">URL Slug <span class="required">*</span></label>
                            <input type="text" class="form-control" id="productSlug" name="slug" 
                                   value="<?= sanitize($formData['slug']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="productDesc" class="form-label">Description</label>
                            <textarea class="form-control" id="productDesc" name="description" rows="5"><?= sanitize($formData['description']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-panel mt-4">
                <div class="panel-header">
                    <h6><i class="bi bi-tag me-2"></i>Pricing & Inventory</h6>
                </div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="productCategory" class="form-label">Category <span class="required">*</span></label>
                            <select class="form-select" id="productCategory" name="category_id" required>
                                <option value="">Select category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $formData['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= sanitize($cat['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="productPrice" class="form-label">Price ($) <span class="required">*</span></label>
                            <input type="number" class="form-control" id="productPrice" name="price" 
                                   step="0.01" min="0.01" value="<?= $formData['price'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="productOldPrice" class="form-label">Old Price ($)</label>
                            <input type="number" class="form-control" id="productOldPrice" name="old_price" 
                                   step="0.01" min="0" value="<?= $formData['old_price'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="productStock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="productStock" name="stock" 
                                   min="0" value="<?= $formData['stock'] ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check admin-check">
                                <input class="form-check-input" type="checkbox" id="productFeatured" name="featured" 
                                       <?= $formData['featured'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="productFeatured">
                                    <i class="bi bi-star-fill" style="color: var(--warning);"></i> Featured
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-panel mt-4">
                <div class="panel-header">
                    <h6><i class="bi bi-image me-2"></i>Product Image</h6>
                </div>
                <div class="panel-body">
                    <div class="current-image mb-3">
                        <label class="form-label">Current Image</label>
                        <img src="<?= baseUrl('assets/images/' . $product['image']) ?>" 
                             alt="<?= sanitize($product['name']) ?>"
                             class="edit-current-img">
                    </div>
                    <div class="image-upload-area" id="uploadArea">
                        <input type="file" class="form-control" id="productImage" name="image" accept="image/*"
                               onchange="previewImage(this)">
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <p>Upload new image to replace</p>
                            <small>Leave empty to keep current image</small>
                        </div>
                        <img id="imagePreview" class="upload-preview" style="display: none;">
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn-nova btn-primary-nova">
                    <i class="bi bi-check-circle"></i> Update Product
                </button>
                <a href="<?= baseUrl('admin/products.php') ?>" class="btn-nova btn-outline-nova">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="admin-panel" style="position: sticky; top: 80px;">
            <div class="panel-header">
                <h6><i class="bi bi-eye me-2"></i>Product Preview</h6>
            </div>
            <div class="panel-body">
                <a href="<?= baseUrl('product-details.php?id=' . $product['id']) ?>" target="_blank" 
                   class="btn-nova btn-accent-nova btn-sm-nova w-100 justify-content-center">
                    <i class="bi bi-eye"></i> View on Store
                </a>
                <p class="mt-3" style="color: var(--text-muted); font-size: 0.85rem;">
                    <i class="bi bi-clock"></i> Created: <?= date('M d, Y', strtotime($product['created_at'])) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
autoSlug('productName', 'productSlug');

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
