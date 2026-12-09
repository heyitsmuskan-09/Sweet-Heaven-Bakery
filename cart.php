<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['customer_id']) && !isset($_SESSION['cust_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Keep the cart compatible with menu.php: each item stores name, price and qty. */
foreach ($_SESSION['cart'] as $id => $item) {
    if (is_array($item)) {
        $_SESSION['cart'][$id] = [
            'name' => $item['name'] ?? '',
            'price' => (float)($item['price'] ?? 0),
            'qty' => max(1, (int)($item['qty'] ?? 1))
        ];
    } else {
        $_SESSION['cart'][$id] = ['name' => '', 'price' => 0, 'qty' => max(1, (int)$item)];
    }
}

if (isset($_POST['update_qty'])) {
    $id = (int)($_POST['product_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id > 0 && isset($_SESSION['cart'][$id])) {
        $current = (int)$_SESSION['cart'][$id]['qty'];
        if ($action === 'increase') {
            $_SESSION['cart'][$id]['qty'] = $current + 1;
        } elseif ($action === 'decrease') {
            if ($current <= 1) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['qty'] = $current - 1;
            }
        } elseif ($action === 'manual') {
            $newQty = max(1, (int)($_POST['qty'] ?? 1));
            $_SESSION['cart'][$id]['qty'] = $newQty;
        }
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'];
$items = [];
$total = 0;
foreach ($cart as $id => $cartItem) {
    $id = (int)$id;
    $stmt = $conn->prepare("SELECT product_name, price, quantity, image FROM product WHERE product_id = ?");
    if (!$stmt) continue;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$product) {
        unset($_SESSION['cart'][$id]);
        continue;
    }
    $qty = max(1, (int)$cartItem['qty']);
    $price = (float)$product['price'];
    $lineTotal = $price * $qty;
    $total += $lineTotal;
    $items[] = ['id'=>$id, 'name'=>$product['product_name'], 'price'=>$price,
                'qty'=>$qty, 'stock'=>(int)$product['quantity'], 'image'=>$product['image'], 'line_total'=>$lineTotal];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Your Cart | Sweet Heaven Bakery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
:root{--brown:#713f37;--dark:#512d27;--cream:#faf7f5;--line:#eee4df}
body{background:var(--cream);font-family:'Segoe UI',Arial,sans-serif;color:#302522}
.page{max-width:1120px;margin:auto;padding:38px 18px}.heading{color:var(--brown);font-weight:800}
.panel{background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 8px 28px #4b30200d;overflow:hidden}
.table thead th{background:var(--brown);color:white;padding:16px;white-space:nowrap}.table td{padding:16px;vertical-align:middle}
.product-img{width:76px;height:68px;object-fit:cover;border-radius:10px;margin-right:12px}
.qty-box{display:flex;align-items:center;justify-content:center;gap:7px}.qty-box form{margin:0}
.qty-btn{width:34px;height:34px;border:0;border-radius:8px;background:#f2e6df;color:var(--brown);font-size:20px;font-weight:800}
.qty-btn:hover{background:var(--brown);color:#fff}.qty-number{width:55px;text-align:center;border:1px solid #dfd0c8;border-radius:8px;padding:6px}
.primary{background:var(--brown);color:#fff;border:0;border-radius:9px;padding:11px 18px;font-weight:700}.primary:hover{background:var(--dark);color:#fff}
.bill-btn{background:#34764b;color:white;border:0;border-radius:9px;padding:12px 22px;font-weight:700}.bill-btn:hover{background:#245c39;color:white}
.price{color:var(--brown);font-weight:800}.empty{padding:55px 20px;text-align:center}
@media(max-width:600px){.page{padding:22px 12px}.product-img{width:55px;height:55px;margin-right:7px}.table td{padding:10px 7px;font-size:13px}.qty-box{gap:3px}.qty-number{width:40px}.qty-btn{width:28px;height:30px}}
</style></head><body>
<div class="page">
 <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
  <div><div class="text-uppercase small fw-bold text-secondary">Sweet Heaven Bakery</div><h2 class="heading mb-0">Shopping Cart</h2><p class="text-secondary mb-0">Review your selected bakery favourites.</p></div>
  <a href="menu.php" class="btn primary"><i class="bi bi-arrow-left me-1"></i> Back to Menu</a>
 </div>
 <?php if (!$items): ?>
  <div class="panel empty"><i class="bi bi-bag display-4" style="color:#bd8a67"></i><h4 class="mt-3">Your cart is waiting</h4><p class="text-secondary">You haven't added any products yet.</p><a href="menu.php" class="btn primary">Explore Menu</a></div>
 <?php else: ?>
  <div class="panel table-responsive">
   <table class="table mb-0">
    <thead><tr><th>Product</th><th>Price</th><th class="text-center">Quantity</th><th>Total</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach($items as $item): ?>
     <tr>
      <td><div class="d-flex align-items-center"><img class="product-img" src="<?= htmlspecialchars($item['image'] ?? '') ?>" alt="" onerror="this.style.display='none'"><strong><?= htmlspecialchars($item['name']) ?></strong></div></td>
      <td>₹<?= number_format($item['price'],2) ?></td>
      <td><div class="qty-box">
       <form method="post"><input type="hidden" name="product_id" value="<?= $item['id'] ?>"><input type="hidden" name="update_qty" value="1"><button class="qty-btn" name="action" value="decrease" aria-label="Decrease">−</button></form>
       <span class="qty-number"><?= $item['qty'] ?></span>
       <form method="post"><input type="hidden" name="product_id" value="<?= $item['id'] ?>"><input type="hidden" name="update_qty" value="1"><button class="qty-btn" name="action" value="increase" aria-label="Increase" <?= $item['qty'] >= $item['stock'] ? 'disabled' : '' ?>>+</button></form>
      </div></td>
      <td class="price">₹<?= number_format($item['line_total'],2) ?></td>
      <td><a class="btn btn-sm btn-outline-danger" href="cart.php?remove=<?= $item['id'] ?>" onclick="return confirm('Remove this product?')"><i class="bi bi-trash"></i> Remove</a></td>
     </tr>
    <?php endforeach; ?>
    </tbody>
   </table>
  </div>
  <div class="panel p-4 mt-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
   <a href="menu.php" class="btn btn-outline-secondary">Continue Shopping</a>
   <div class="text-end"><div class="text-secondary">Cart Total</div><div class="fs-3 price mb-2">₹<?= number_format($total,2) ?></div><a href="bill.php" class="btn bill-btn">Generate Bill <i class="bi bi-arrow-right"></i></a></div>
  </div>
 <?php endif; ?>
</div></body></html>