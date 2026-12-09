<?php
require_once '../db.php';
$pageTitle = 'Add Category';
$error = '';
$name = ''; $description = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name === '') $error = 'Please enter a category name.';
    else {
        $stmt = $conn->prepare("INSERT INTO categories (category_name,description) VALUES (?,?)");
        $stmt->bind_param("ss", $name, $description);
        if ($stmt->execute()) { $stmt->close(); header("Location: view_categories.php?saved=1"); exit; }
        $error = 'Could not add category. The category name may already exist.';
        $stmt->close();
    }
}
require '../header.php';
?>
<div class="content-card form-panel"><h2 class="section-heading mb-4">Category Information</h2>
<?php if($error):?><div class="alert alert-danger"><?= h($error) ?></div><?php endif;?>
<form method="post"><div class="mb-3"><label class="form-label">Category Name *</label><input class="form-control" name="category_name" value="<?= h($name) ?>" placeholder="Example: Celebration Cakes" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3" placeholder="Short category description"><?= h($description) ?></textarea></div>
<button class="btn btn-primary">Save Category</button> <a href="view_categories.php" class="btn btn-light">Cancel</a></form></div>
<?php require '../footer.php'; ?>
