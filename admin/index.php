<?php
$adminPage = 'dashboard';
$pageTitle = 'Dashboard';

require_once __DIR__ . '/header.php';

$stats = getDashboardStats();
$recentOrders = getAllOrders(10);
?>

<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="admin-stat-card">
            <div class="stat-icon" style="background: rgba(108, 92, 231, 0.15); color: #6C5CE7;">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($stats['total_products']) ?></h3>
                <p>Total Products</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="admin-stat-card">
            <div class="stat-icon" style="background: rgba(0, 210, 255, 0.15); color: #00D2FF;">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($stats['total_orders']) ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="admin-stat-card">
            <div class="stat-icon" style="background: rgba(0, 230, 118, 0.15); color: #00E676;">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div class="stat-info">
                <h3><?= formatPrice($stats['total_revenue']) ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="admin-stat-card">
            <div class="stat-icon" style="background: rgba(255, 214, 0, 0.15); color: #FFD600;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($stats['total_users']) ?></h3>
                <p>Registered Users</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="admin-panel">
            <div class="panel-header">
                <h6><i class="bi bi-lightning-fill me-2"></i>Quick Actions</h6>
            </div>
            <div class="panel-body">
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= baseUrl('admin/add-product.php') ?>" class="btn-nova btn-primary-nova btn-sm-nova">
                        <i class="bi bi-plus-circle"></i> Add Product
                    </a>
                    <a href="<?= baseUrl('admin/products.php') ?>" class="btn-nova btn-outline-nova btn-sm-nova">
                        <i class="bi bi-box-seam"></i> Manage Products
                    </a>
                    <a href="<?= baseUrl('admin/orders.php') ?>" class="btn-nova btn-outline-nova btn-sm-nova">
                        <i class="bi bi-receipt"></i> View Orders
                    </a>
                    <a href="<?= baseUrl() ?>" class="btn-nova btn-accent-nova btn-sm-nova" target="_blank">
                        <i class="bi bi-shop"></i> View Store
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-panel">
            <div class="panel-header">
                <h6><i class="bi bi-clock-history me-2"></i>Recent Orders</h6>
                <a href="<?= baseUrl('admin/orders.php') ?>" class="panel-link">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="panel-body">
                <?php if (empty($recentOrders)): ?>
                <div class="text-center py-4" style="color: var(--text-muted);">
                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                    <p class="mt-2">No orders yet</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><span class="order-id">#<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></span></td>
                                <td>
                                    <div class="customer-cell">
                                        <span class="customer-name"><?= sanitize($order['customer_name']) ?></span>
                                        <span class="customer-email"><?= sanitize($order['customer_email']) ?></span>
                                    </div>
                                </td>
                                <td class="fw-semibold"><?= formatPrice($order['total']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $order['status'] ?>">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </td>
                                <td style="color: var(--text-muted); font-size: 0.85rem;">
                                    <?= date('M d, Y', strtotime($order['created_at'])) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-panel">
            <div class="panel-header">
                <h6><i class="bi bi-shield-check me-2"></i>Admin Info</h6>
            </div>
            <div class="panel-body">
                <div class="admin-info-item">
                    <i class="bi bi-person-badge"></i>
                    <div>
                        <span class="info-label">Admin Name</span>
                        <span class="info-value"><?= sanitize($adminUser['name']) ?></span>
                    </div>
                </div>
                <div class="admin-info-item">
                    <i class="bi bi-envelope-at"></i>
                    <div>
                        <span class="info-label">Admin Email</span>
                        <span class="info-value"><?= getAdminEmail() ?></span>
                    </div>
                </div>
                <div class="admin-info-item">
                    <i class="bi bi-shield-lock"></i>
                    <div>
                        <span class="info-label">Role</span>
                        <span class="info-value" style="color: var(--accent);">Administrator</span>
                    </div>
                </div>
                <div class="admin-info-item">
                    <i class="bi bi-chat-dots"></i>
                    <div>
                        <span class="info-label">Messages</span>
                        <span class="info-value"><?= $stats['total_messages'] ?> received</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
