<?php
require_once '../db.php';
$pageTitle='Order Management';
$allowedStatuses=['Pending','Confirmed','Preparing','Delivered','Cancelled'];
$notice='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $orderId=(int)($_POST['order_id']??0);$status=$_POST['order_status']??'';
    if($orderId>0 && in_array($status,$allowedStatuses,true)){
        $stmt=$conn->prepare("UPDATE orders SET order_status=? WHERE order_id=?");
        $stmt->bind_param("si",$status,$orderId);$stmt->execute();$stmt->close();$notice='Order status updated successfully.';
    }
}
require '../header.php';
$orders=$conn->query("SELECT o.*,c.customer_name FROM orders o LEFT JOIN customers c ON c.customer_id=o.customer_id ORDER BY o.order_id DESC");
?>
<div class="content-card"><?php if($notice):?><div class="alert alert-success"><?= h($notice) ?></div><?php endif;?>
<div class="mb-3"><h2 class="section-heading">All Orders</h2><div class="muted small mt-1">Review orders and update their delivery status.</div></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Order ID</th><th>Customer</th><th>Order Date</th><th>Subtotal</th><th>Discount</th><th>Grand Total</th><th>Status</th><th>Details</th></tr></thead><tbody>
<?php if($orders && $orders->num_rows):while($o=$orders->fetch_assoc()):$currentStatus=$o['order_status']??'Pending';?><tr><td>#<?= (int)$o['order_id'] ?></td><td><?= h($o['customer_name']??('Customer #'.$o['customer_id'])) ?></td><td><?= h($o['order_date']) ?></td><td><?= rupees($o['subtotal']) ?></td><td><?= rupees($o['discount']) ?></td><td><strong><?= rupees($o['grand_total']) ?></strong></td>
<td><form method="post" class="d-flex gap-1"><input type="hidden" name="order_id" value="<?= (int)$o['order_id'] ?>"><select class="form-select form-select-sm" name="order_status"><?php foreach($allowedStatuses as $status):?><option value="<?= h($status) ?>" <?= $currentStatus===$status?'selected':'' ?>><?= h($status) ?></option><?php endforeach;?></select><button class="btn btn-sm btn-primary">Save</button></form></td>
<td><a class="btn btn-sm btn-outline-primary" href="order_details.php?id=<?= (int)$o['order_id'] ?>">View</a></td></tr><?php endwhile;else:?><tr><td colspan="8" class="empty-state">No orders found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require '../footer.php'; ?>
