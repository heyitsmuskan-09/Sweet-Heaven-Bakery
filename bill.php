<?php
session_start();
require_once "db.php";
if (!isset($_SESSION['customer_id']) && !isset($_SESSION['cust_id'])) {
    header("Location: index.php"); exit();
}
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    header("Location: cart.php"); exit();
}

$customerId = (int)($_SESSION['customer_id'] ?? $_SESSION['cust_id']);
$customerName = $_SESSION['customer_name'] ?? $_SESSION['name'] ?? 'Valued Customer';
$customerAddress = $_SESSION['customer_address'] ?? $_SESSION['address'] ?? 'Not provided';

$items = [];
$subtotal = 0;
$error = '';
foreach ($_SESSION['cart'] as $id => $cartItem) {
    $id = (int)$id;
    $qty = is_array($cartItem) ? (int)($cartItem['qty'] ?? 0) : (int)$cartItem;
    if ($id <= 0 || $qty <= 0) continue;
    $stmt = $conn->prepare("SELECT product_id, product_name, price, quantity FROM product WHERE product_id=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $product = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if (!$product) continue;
    if ($qty > (int)$product['quantity']) {
        $error = "The available stock for " . $product['product_name'] . " is " . (int)$product['quantity'] . ". Please update your cart.";
        break;
    }
    $price = (float)$product['price'];
    $lineTotal = $price * $qty;
    $subtotal += $lineTotal;
    $items[] = ['id'=>$id, 'name'=>$product['product_name'], 'price'=>$price, 'qty'=>$qty, 'total'=>$lineTotal];
}
if (!$error && !$items) $error = "No valid products were found in your cart.";

$discount = $subtotal >= 1000 ? $subtotal * 0.10 : 0;
$grandTotal = $subtotal - $discount;
$orderId = 0;

/* Save the order and its line items, then reduce stock in one database transaction. */
if (!$error && !isset($_SESSION['bill_order_id'])) {
    $conn->begin_transaction();
    try {
        $orderStmt = $conn->prepare("INSERT INTO orders (customer_id, subtotal, discount, grand_total) VALUES (?, ?, ?, ?)");
        if (!$orderStmt) throw new Exception("Could not prepare order record. Check the orders table structure.");
        $orderStmt->bind_param("iddd", $customerId, $subtotal, $discount, $grandTotal);
        if (!$orderStmt->execute()) throw new Exception("Could not save order: " . $orderStmt->error);
        $orderId = $conn->insert_id;
        $orderStmt->close();

        $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, qty, total) VALUES (?, ?, ?, ?, ?)");
        if (!$itemStmt) throw new Exception("Could not prepare order items. Check the order_items table structure.");
        $stockStmt = $conn->prepare("UPDATE product SET quantity = quantity - ? WHERE product_id = ? AND quantity >= ?");
        if (!$stockStmt) throw new Exception("Could not prepare stock update.");
        foreach ($items as $item) {
            $name = $item['name']; $price = $item['price']; $qty = $item['qty']; $line = $item['total'];
            $itemStmt->bind_param("isdid", $orderId, $name, $price, $qty, $line);
            if (!$itemStmt->execute()) throw new Exception("Could not save an order item.");
            $stockStmt->bind_param("iii", $qty, $item['id'], $qty);
            if (!$stockStmt->execute() || $stockStmt->affected_rows !== 1) throw new Exception("Stock changed while generating the bill. Please try again.");
        }
        $itemStmt->close(); $stockStmt->close();
        $conn->commit();
        $_SESSION['bill_order_id'] = $orderId;
        $_SESSION['cart'] = [];
    } catch (Throwable $e) {
        $conn->rollback();
        $error = $e->getMessage();
    }
} elseif (!$error) {
    $orderId = (int)$_SESSION['bill_order_id'];
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Order Bill | Sweet Heaven Bakery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f2eeeb;font-family:'Segoe UI',Arial,sans-serif;color:#302522}
.bill{max-width:850px;margin:35px auto;background:#fff;padding:42px;border-radius:12px;box-shadow:0 8px 30px #3d292014}
.brand{color:#713f37;font-weight:900;letter-spacing:.5px}.muted{color:#887970}.bill th{background:#713f37;color:#fff}
.total{color:#713f37;font-weight:900}.grand{font-size:24px;border-top:2px solid #eadbd3;padding-top:12px}
@media print{body{background:#fff}.bill{box-shadow:none;margin:0 auto;padding:10px}.no-print{display:none!important}}
@media(max-width:600px){.bill{margin:12px;padding:20px}.bill h1{font-size:25px}}
</style></head><body><div class="bill">
<?php if ($error): ?><div class="alert alert-warning"><strong>Bill could not be generated.</strong><br><?= htmlspecialchars($error) ?></div><a href="cart.php" class="btn btn-dark">Return to Cart</a>
<?php else: ?>
<div class="text-center mb-4"><div class="brand fs-2">SWEET HEAVEN BAKERY</div><div class="muted">Freshness in Every Bite</div><hr></div>
<div class="row mb-4"><div class="col-sm-6"><p class="mb-1"><strong>Bill No:</strong> <?= $orderId ?></p><p class="mb-1"><strong>Date:</strong> <?= date('d M Y, h:i A') ?></p></div><div class="col-sm-6 text-sm-end"><p class="mb-1"><strong>Customer:</strong> <?= htmlspecialchars($customerName) ?></p><p class="mb-1"><strong>Address:</strong> <?= htmlspecialchars($customerAddress) ?></p></div></div>
<div class="table-responsive"><table class="table table-bordered align-middle"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th class="text-end">Amount</th></tr></thead><tbody>
<?php foreach($items as $item): ?><tr><td><?= htmlspecialchars($item['name']) ?></td><td>₹<?= number_format($item['price'],2) ?></td><td><?= $item['qty'] ?></td><td class="text-end">₹<?= number_format($item['total'],2) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="row justify-content-end"><div class="col-sm-6"><div class="d-flex justify-content-between"><span>Subtotal</span><strong>₹<?= number_format($subtotal,2) ?></strong></div><div class="d-flex justify-content-between"><span>Discount (10% on orders ₹1,000+)</span><strong>− ₹<?= number_format($discount,2) ?></strong></div><div class="d-flex justify-content-between grand mt-2"><span>Grand Total</span><span class="total">₹<?= number_format($grandTotal,2) ?></span></div></div></div>
<div class="text-center mt-5"><p class="brand mb-1">Thank you for shopping with us!</p><p class="muted">We appreciate your order.</p></div>
<div class="text-center mt-4 no-print"><button onclick="window.print()" class="btn btn-success px-4">Print Bill</button><a href="menu.php" class="btn btn-dark px-4">Back to Menu</a></div>
<?php endif; ?></div></body></html>