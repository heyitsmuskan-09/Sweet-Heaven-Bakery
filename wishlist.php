<?php
session_start();
require_once "db.php";
if (!isset($_SESSION['customer_id']) && !isset($_SESSION['cust_id'])) {
    header("Location: index.php"); exit();
}
$_SESSION['wishlist'] = $_SESSION['wishlist'] ?? [];
$_SESSION['cart'] = $_SESSION['cart'] ?? [];

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    $_SESSION['wishlist'] = array_values(array_filter($_SESSION['wishlist'], fn($x) => (int)$x !== $id));
    header("Location: wishlist.php"); exit();
}
if (isset($_POST['buy_now'])) {
    $id = (int)($_POST['product_id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $stmt = $conn->prepare("SELECT product_id, product_name, price, quantity FROM product WHERE product_id=?");
    $stmt->bind_param("i", $id); $stmt->execute(); $p = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if ($p && (int)$p['quantity'] >= $qty) {
        unset($_SESSION['bill_order_id']);
        if (!isset($_SESSION['cart'][$id]) || !is_array($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = ['name'=>$p['product_name'], 'price'=>$p['price'], 'qty'=>0];
        }
        $_SESSION['cart'][$id]['name'] = $p['product_name'];
        $_SESSION['cart'][$id]['price'] = $p['price'];
        $_SESSION['cart'][$id]['qty'] += $qty;
        header("Location: bill.php"); exit();
    }
    $message = "The selected quantity is not available in stock.";
}

$products = [];
$ids = array_values(array_unique(array_filter(array_map('intval', $_SESSION['wishlist']))));
if ($ids) {
    $idList = implode(',', $ids);
    $result = $conn->query("SELECT * FROM product WHERE product_id IN ($idList) ORDER BY product_name");
    if ($result) while ($row = $result->fetch_assoc()) $products[] = $row;
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Wishlist | Sweet Heaven Bakery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
:root{--brown:#713f37;--dark:#512d27;--cream:#faf7f5;--line:#eee4df}
body{background:var(--cream);font-family:'Segoe UI',Arial,sans-serif;color:#302522}
.page{max-width:1150px;margin:auto;padding:38px 18px}.heading{color:var(--brown);font-weight:800}
.product-card{height:100%;background:#fff;border:1px solid var(--line);border-radius:17px;overflow:hidden;box-shadow:0 5px 22px #4b30200c;transition:.2s}
.product-card:hover{transform:translateY(-4px);box-shadow:0 12px 28px #4b30201a}
.product-card img{width:100%;height:210px;object-fit:cover}.body{padding:18px}.price{font-size:21px;font-weight:800;color:var(--brown)}
.btn-brown{background:var(--brown);color:white;border:0;border-radius:9px;font-weight:700}.btn-brown:hover{background:var(--dark);color:white}
.btn-green{background:#34764b;color:white;border:0;border-radius:9px;font-weight:700}.btn-green:hover{background:#245c39;color:white}
.qty{width:68px;border:1px solid #dfd0c8;border-radius:8px;padding:7px;text-align:center}
.empty{background:#fff;border:1px solid var(--line);border-radius:16px;padding:55px 20px;text-align:center}
</style></head><body><div class="page">
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
 <div><div class="small text-uppercase fw-bold text-secondary">Sweet Heaven Bakery</div><h2 class="heading mb-0"><i class="bi bi-heart-fill"></i> My Wishlist</h2><p class="text-secondary mb-0">Your saved favourites, all in one place.</p></div>
 <a href="menu.php" class="btn btn-brown px-3 py-2"><i class="bi bi-arrow-left"></i> Back to Menu</a>
</div>
<?php if (!empty($message)): ?><div class="alert alert-warning"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if (!$products): ?><div class="empty"><i class="bi bi-heart display-4" style="color:#bd8a67"></i><h4 class="mt-3">Your wishlist is empty</h4><p class="text-secondary">Save the products you love and they will appear here.</p><a href="menu.php" class="btn btn-brown px-4">Explore Menu</a></div>
<?php else: ?><div class="row g-4">
<?php foreach($products as $p): ?><div class="col-12 col-sm-6 col-lg-4"><div class="product-card">
<img src="<?= htmlspecialchars($p['image'] ?? '') ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" onerror="this.style.display='none'">
<div class="body"><h5 class="fw-bold"><?= htmlspecialchars($p['product_name']) ?></h5>
<p class="text-secondary small mb-2"><?= htmlspecialchars($p['description'] ?? 'Freshly prepared with quality ingredients.') ?></p>
<div class="price mb-3">₹<?= number_format((float)$p['price'],2) ?></div>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
<a href="wishlist.php?remove=<?= (int)$p['product_id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Remove from wishlist?')"><i class="bi bi-trash"></i> Remove</a>
<form method="post" class="d-flex align-items-center gap-2"><input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>"><input class="qty" type="number" name="qty" value="1" min="1" max="<?= (int)$p['quantity'] ?>" aria-label="Quantity" <?= (int)$p['quantity'] < 1 ? 'disabled' : '' ?>><button class="btn btn-green" name="buy_now" value="1" <?= (int)$p['quantity'] < 1 ? 'disabled' : '' ?>><i class="bi bi-bag-check"></i> Buy Now</button></form>
</div></div></div></div><?php endforeach; ?>
</div><?php endif; ?>
</div></body></html>