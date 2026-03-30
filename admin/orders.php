<?php
$adminPage = 'orders';
$pageTitle = 'Orders';

require_once __DIR__ . '/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    updateOrderStatus((int)$_POST['order_id'], $_POST['status']);
    header('Location: ' . baseUrl('admin/orders.php?msg=updated'));
    exit;
}

$orders = getAllOrders(100);
$msg = $_GET['msg'] ?? '';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: var(--text-muted); margin: 0;">
        <span style="color: var(--text-primary); font-weight: 600;"><?= count($orders) ?></span> orders total
    </p>
</div>

<?php if ($msg === 'updated'): ?>
<div class="admin-alert admin-alert-success">
    <i class="bi bi-check-circle-fill"></i> Order status updated!
</div>
<?php endif; ?>

<div class="admin-panel">
    <div class="panel-body" style="padding: 0;">
        <?php if (empty($orders)): ?>
        <div class="text-center py-5" style="color: var(--text-muted);">
            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
            <h5 class="mt-3">No Orders Yet</h5>
            <p>Orders will appear here once customers start purchasing.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <span class="order-id">#<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></span>
                        </td>
                        <td>
                            <div class="customer-cell">
                                <span class="customer-name"><?= sanitize($order['customer_name']) ?></span>
                                <span class="customer-email"><?= sanitize($order['customer_email']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="item-count-badge"><?= $order['item_count'] ?> items</span>
                        </td>
                        <td class="fw-semibold" style="color: var(--primary-light);">
                            <?= formatPrice($order['total']) ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?= $order['status'] ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </td>
                        <td style="color: var(--text-muted); font-size: 0.85rem;">
                            <?= date('M d, Y', strtotime($order['created_at'])) ?>
                            <br>
                            <small><?= date('h:i A', strtotime($order['created_at'])) ?></small>
                        </td>
                        <td>
                            <form method="POST" class="d-inline-flex gap-2 align-items-center">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status" class="form-select form-select-sm admin-status-select">
                                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                    <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                </select>
                                <button type="submit" class="admin-action-btn admin-action-edit" title="Update Status">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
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
