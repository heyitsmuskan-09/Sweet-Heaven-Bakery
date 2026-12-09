<?php
require_once '../db.php';
$pageTitle = 'Add New Product';
$error = '';
$categories = $conn->query("SELECT category_id,category_name FROM categories ORDER BY category_name");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['product_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $imagePath = '';

    if ($name === '' || $categoryId <= 0 || $price < 0 || $quantity < 0) {
        $error = 'Please enter valid product details.';
    } elseif (empty($_FILES['image']['name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a product image.';
    } else {
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array($extension, $allowed, true) || $_FILES['image']['size'] > 3 * 1024 * 1024) {
            $error = 'Image must be JPG, JPEG, PNG or WEBP and under 3 MB.';
        } else {
            $uploadDir = __DIR__ . '/../../../images/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
            $fileName = 'admin_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = 'images/' . $fileName;
                $stmt = $conn->prepare("INSERT INTO product (category_id,product_name,description,price,quantity,image) VALUES (?,?,?,?,?,?)");
                $stmt->bind_param("issdis", $categoryId, $name, $description, $price, $quantity, $imagePath);
                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: view_products.php?saved=1"); exit;
                }
                $error = 'Could not save product: ' . $stmt->error;
                $stmt->close();
            } else {
                $error = 'Image upload failed. Check the project images folder permissions.';
            }
        }
    }
}
require '../header.php';
?>
<div class="content-card form-panel">
<h2 class="section-heading mb-4">Product Information</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Product Name *</label><input class="form-control" type="text" name="product_name" value="<?= h($_POST['product_name'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Category *</label><select class="form-select" name="category_id" required><option value="">Select a category</option><?php if($categories):while($cat=$categories->fetch_assoc()):?><option value="<?= (int)$cat['category_id'] ?>" <?= (($_POST['category_id']??'')==$cat['category_id'])?'selected':'' ?>><?= h($cat['category_name']) ?></option><?php endwhile;endif;?></select></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= h($_POST['description'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Price (₹) *</label><input class="form-control" type="number" name="price" min="0" step="0.01" value="<?= h($_POST['price'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Stock Quantity *</label><input class="form-control" type="number" name="quantity" min="0" value="<?= h($_POST['quantity'] ?? '0') ?>" required></div>
<div class="col-12"><label class="form-label">Product Image *</label><input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required><div class="form-text">Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 3 MB.</div></div>
</div><div class="mt-4"><button class="btn btn-primary">Save Product</button> <a href="view_products.php" class="btn btn-light">Cancel</a></div>
</form></div>
<?php require '../footer.php'; ?>
