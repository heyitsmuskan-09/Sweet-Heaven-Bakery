<?php
require_once '../db.php';
$pageTitle = 'Product Management';
require '../header.php';
$result = $conn->query("SELECT p.*, c.category_name FROM product p LEFT JOIN categories c ON p.category_id=c.category_id ORDER BY p.product_id DESC");
?>
<div class="content-card">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h2 class="section-heading">All Products</h2><div class="muted small mt-1">Manage your bakery product catalogue and stock.</div></div><a href="add_product.php" class="btn btn-primary">+ Add Product</a></div>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Product saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Product deleted successfully.</div><?php endif; ?>
<div class="table-responsive"><table class="table"><thead><tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
<?php if ($result && $result->num_rows): while ($p=$result->fetch_assoc()): ?>
<tr>
<td><img class="product-thumb" src="<?= h($PROJECT_URL . ltrim($p['image'], '/')) ?>" alt="<?= h($p['product_name']) ?>" onerror="this.src='https://placehold.co/100x90/f8edf0/9a6578?text=Bakery'"></td>
<td><strong><?= h($p['product_name']) ?></strong><div class="small muted"><?= h($p['description']) ?></div></td>
<td><?= h($p['category_name'] ?? ('Category #' . $p['category_id'])) ?></td><td><?= rupees($p['price']) ?></td><td><span class="badge-soft"><?= (int)$p['quantity'] ?> in stock</span></td>
<td><div class="action-group"><a class="btn btn-sm btn-outline-primary" href="edit_product.php?id=<?= (int)$p['product_id'] ?>">Edit</a><a class="btn btn-sm btn-outline-danger" href="delete_product.php?id=<?= (int)$p['product_id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a></div></td>
</tr>
<?php endwhile; else: ?><tr><td colspan="6" class="empty-state">No products found. Add your first product.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../footer.php'; ?>
