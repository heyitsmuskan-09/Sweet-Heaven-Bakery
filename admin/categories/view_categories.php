<?php
require_once '../db.php';
$pageTitle = 'Category Management';
require '../header.php';
$categories = $conn->query("SELECT c.category_id,c.category_name,c.description,COUNT(p.product_id) AS product_count FROM categories c LEFT JOIN product p ON p.category_id=c.category_id GROUP BY c.category_id,c.category_name,c.description ORDER BY c.category_id");
?>
<div class="content-card">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h2 class="section-heading">Product Categories</h2><div class="muted small mt-1">Organize products by category.</div></div><a href="add_category.php" class="btn btn-primary">+ Add Category</a></div>
<?php if(isset($_GET['saved'])):?><div class="alert alert-success">Category saved successfully.</div><?php endif;?>
<?php if(isset($_GET['deleted'])):?><div class="alert alert-success">Category deleted successfully.</div><?php endif;?>
<?php if(isset($_GET['used'])):?><div class="alert alert-warning">This category still has products. Move or delete those products before deleting the category.</div><?php endif;?>
<div class="table-responsive"><table class="table"><thead><tr><th>Category ID</th><th>Category Name</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead><tbody>
<?php if($categories && $categories->num_rows):while($cat=$categories->fetch_assoc()):?><tr><td>#<?= (int)$cat['category_id'] ?></td><td><strong><?= h($cat['category_name']) ?></strong></td><td><?= h($cat['description']) ?></td><td><span class="badge-soft"><?= (int)$cat['product_count'] ?> products</span></td><td><div class="action-group"><a class="btn btn-sm btn-outline-primary" href="edit_category.php?id=<?= (int)$cat['category_id'] ?>">Edit</a><a class="btn btn-sm btn-outline-danger" href="delete_category.php?id=<?= (int)$cat['category_id'] ?>" onclick="return confirm('Delete this category?')">Delete</a></div></td></tr><?php endwhile;else:?><tr><td colspan="5" class="empty-state">No categories found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require '../footer.php'; ?>
