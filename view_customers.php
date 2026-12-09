<?php
require_once '../db.php';
$pageTitle='Customer Management';
require '../header.php';
$customers=$conn->query("SELECT c.*,COUNT(o.order_id) AS order_count,COALESCE(SUM(o.grand_total),0) AS amount_spent FROM customers c LEFT JOIN orders o ON o.customer_id=c.customer_id GROUP BY c.customer_id ORDER BY c.customer_id DESC");
?>
<div class="content-card"><div class="mb-3"><h2 class="section-heading">Registered Customers</h2><div class="muted small mt-1">View customer contact information and purchase history.</div></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Customer ID</th><th>Customer Name</th><th>Mobile</th><th>Email</th><th>Address</th><th>Orders</th><th>Total Spent</th></tr></thead><tbody>
<?php if($customers && $customers->num_rows):while($c=$customers->fetch_assoc()):?><tr><td>#<?= (int)$c['customer_id'] ?></td><td><strong><?= h($c['customer_name']) ?></strong></td><td><?= h($c['mobile']) ?></td><td><?= h($c['email']) ?></td><td><?= h($c['address']) ?></td><td><?= (int)$c['order_count'] ?></td><td><?= rupees($c['amount_spent']) ?></td></tr><?php endwhile;else:?><tr><td colspan="7" class="empty-state">No customers registered yet.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require '../footer.php'; ?>
