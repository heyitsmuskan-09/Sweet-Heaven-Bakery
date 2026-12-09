<?php
require_once '../db.php';
$id=(int)($_GET['id']??0);
$stmt=$conn->prepare("SELECT o.*,c.customer_name,c.mobile,c.email,c.address FROM orders o LEFT JOIN customers c ON c.customer_id=o.customer_id WHERE o.order_id=?");
$stmt->bind_param("i",$id);$stmt->execute();$order=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$order){header("Location: view_orders.php");exit;}
$itemsStmt=$conn->prepare("SELECT item_id,product_name,price,qty,total FROM order_items WHERE order_id=?");
$itemsStmt->bind_param("i",$id);$itemsStmt->execute();$items=$itemsStmt->get_result();
$pageTitle='Order Details';
require '../header.php';
?>
<div class="content-card mb-3"><div class="d-flex justify-content-between flex-wrap gap-3"><div><h2 class="section-heading mb-3">Order #<?= (int)$order['order_id'] ?></h2>
<p class="mb-1"><strong>Customer:</strong> <?= h($order['customer_name']??'Not available') ?></p><p class="mb-1"><strong>Mobile:</strong> <?= h($order['mobile']??'') ?></p><p class="mb-1"><strong>Email:</strong> <?= h($order['email']??'') ?></p><p class="mb-0"><strong>Address:</strong> <?= h($order['address']??'') ?></p></div>
<div class="text-md-end"><div class="muted small">ORDER DATE</div><strong><?= h($order['order_date']) ?></strong><div class="mt-2"><span class="badge-soft"><?= h($order['order_status']??'Pending') ?></span></div></div></div></div>
<div class="content-card"><h2 class="section-heading mb-3">Order Items</h2><div class="table-responsive"><table class="table"><thead><tr><th>Item ID</th><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr></thead><tbody>
<?php if($items && $items->num_rows):while($item=$items->fetch_assoc()):?><tr><td><?= (int)$item['item_id'] ?></td><td><?= h($item['product_name']) ?></td><td><?= rupees($item['price']) ?></td><td><?= (int)$item['qty'] ?></td><td><?= rupees($item['total']) ?></td></tr><?php endwhile;else:?><tr><td colspan="5" class="empty-state">No order items found.</td></tr><?php endif;?>
</tbody></table></div><div class="row justify-content-end mt-3"><div class="col-md-5 col-lg-4"><div class="d-flex justify-content-between py-1"><span class="muted">Subtotal</span><strong><?= rupees($order['subtotal']) ?></strong></div><div class="d-flex justify-content-between py-1"><span class="muted">Discount</span><strong><?= rupees($order['discount']) ?></strong></div><hr><div class="d-flex justify-content-between"><span class="fw-bold">Grand Total</span><strong class="fs-5"><?= rupees($order['grand_total']) ?></strong></div></div></div>
<a href="view_orders.php" class="btn btn-light mt-3">← Back to Orders</a></div>
<?php require '../footer.php'; ?>
