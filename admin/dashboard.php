<?php
require_once 'db.php';
$pageTitle = 'Dashboard';
require 'header.php';
function getCount($conn, $sql) {
    $result = $conn->query($sql);
    if (!$result) return 0;
    $row = $result->fetch_row();
    return $row[0] ?? 0;
}
$totalProducts = getCount($conn, "SELECT COUNT(*) FROM product");
$totalCategories = getCount($conn, "SELECT COUNT(*) FROM categories");
$totalCustomers = getCount($conn, "SELECT COUNT(*) FROM customers");
$totalOrders = getCount($conn, "SELECT COUNT(*) FROM orders");
$totalSales = getCount($conn, "SELECT COALESCE(SUM(grand_total),0) FROM orders");
$recentOrders = $conn->query("SELECT o.order_id,o.customer_id,o.grand_total,o.order_date,COALESCE(o.order_status,'Pending') AS order_status,c.customer_name FROM orders o LEFT JOIN customers c ON c.customer_id=o.customer_id ORDER BY o.order_id DESC LIMIT 6");
?>
<div class="row g-3 mb-4">
<?php foreach ([['Total Products',$totalProducts,'▣'],['Categories',$totalCategories,'▤'],['Customers',$totalCustomers,'♙'],['Total Orders',$totalOrders,'▧'],['Total Sales',rupees($totalSales),'₹']] as $card): ?>
<div class="col-12 col-sm-6 col-xl">
    <div class="stat-card"><div class="stat-top"><span class="stat-label"><?= h($card[0]) ?></span><span class="stat-icon"><?= h($card[2]) ?></span></div><div class="stat-number"><?= h($card[1]) ?></div></div>
</div>
<?php endforeach; ?>
</div>
<div class="content-card">
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="section-heading">Recent Orders</h2><a class="btn btn-sm btn-primary" href="<?= h($ADMIN_URL) ?>orders/view_orders.php">View All Orders</a></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Grand Total</th><th>Status</th></tr></thead><tbody>
<?php if ($recentOrders && $recentOrders->num_rows): while ($row=$recentOrders->fetch_assoc()): ?>
<tr><td>#<?= (int)$row['order_id'] ?></td><td><?= h($row['customer_name'] ?? ('Customer #' . $row['customer_id'])) ?></td><td><?= h($row['order_date']) ?></td><td><strong><?= rupees($row['grand_total']) ?></strong></td><td><span class="badge-soft"><?= h($row['order_status']) ?></span></td></tr>
<?php endwhile; else: ?><tr><td colspan="5" class="empty-state">No orders have been placed yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require 'footer.php'; ?>
