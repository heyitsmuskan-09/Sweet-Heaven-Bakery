<?php
require_once '../db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM product WHERE product_id=?");
$stmt->bind_param("i", $id); $stmt->execute(); $product = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$product) { header("Location: view_products.php"); exit; }
$pageTitle = 'Edit Product';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['product_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $imagePath = $product['image'];

    if ($name === '' || $categoryId <= 0 || $price < 0 || $quantity < 0) {
        $error = 'Please enter valid product details.';
    } elseif (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) $error = 'Image upload failed.';
        else {
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, ['jpg','jpeg','png','webp'], true) || $_FILES['image']['size'] > 3*1024*1024) $error = 'Image must be JPG, JPEG, PNG or WEBP and under 3 MB.';
            else {
                $uploadDir = __DIR__ . '/../../../images/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
                $fileName = 'admin_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) $imagePath = 'images/' . $fileName;
                else $error = 'Image upload failed. Check the project images folder permissions.';
            }
        }
    }
    if (!$error) {
        $update = $conn->prepare("UPDATE product SET category_id=?,product_name=?,description=?,price=?,quantity=?,image=? WHERE product_id=?");
        $update->bind_param("issdisi", $categoryId, $name, $description, $price, $quantity, $imagePath, $id);
        if ($update->execute()) { $update->close(); header("Location: view_products.php?saved=1"); exit; }
        $error = 'Could not update product: ' . $update->error; $update->close();
    }
    $product = array_merge($product, ['category_id'=>$categoryId,'product_name'=>$name,'description'=>$description,'price'=>$price,'quantity'=>$quantity,'image'=>$imagePath]);
}
$categories = $conn->query("SELECT category_id,category_name FROM categories ORDER BY category_name");
require '../header.php';
?>
<div class="content-card form-panel">
<h2 class="section-heading mb-4">Update Product Details</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Product Name *</label><input class="form-control" name="product_name" value="<?= h($product['product_name']) ?>" required></div>
<div class="col-md-6"><label class="form-label">Category *</label><select class="form-select" name="category_id" required><?php while($cat=$categories->fetch_assoc()):?><option value="<?= (int)$cat['category_id'] ?>" <?= (int)$product['category_id']===(int)$cat['category_id']?'selected':'' ?>><?= h($cat['category_name']) ?></option><?php endwhile;?></select></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= h($product['description']) ?></textarea></div>
<div class="col-md-6"><label class="form-label">Price (₹) *</label><input class="form-control" type="number" min="0" step="0.01" name="price" value="<?= h($product['price']) ?>" required></div>
<div class="col-md-6"><label class="form-label">Stock Quantity *</label><input class="form-control" type="number" min="0" name="quantity" value="<?= h($product['quantity']) ?>" required></div>
<div class="col-12"><label class="form-label">Change Product Image</label><input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"><div class="form-text">Leave empty to keep the current image.</div></div>
</div><div class="mt-4"><button class="btn btn-primary">Update Product</button> <a href="view_products.php" class="btn btn-light">Cancel</a></div></form></div>
<?php require '../footer.php'; ?>
