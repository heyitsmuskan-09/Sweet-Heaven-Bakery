<?php
require_once '../db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM categories WHERE category_id=?");
$stmt->bind_param("i",$id);$stmt->execute();$category=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$category){header("Location: view_categories.php");exit;}
$pageTitle='Edit Category';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['category_name']??'');$description=trim($_POST['description']??'');
if($name==='')$error='Please enter a category name.';
else{$up=$conn->prepare("UPDATE categories SET category_name=?,description=? WHERE category_id=?");$up->bind_param("ssi",$name,$description,$id);if($up->execute()){$up->close();header("Location: view_categories.php?saved=1");exit;}$error='Could not update category. The name may already be in use.';$up->close();$category['category_name']=$name;$category['description']=$description;}
}
require '../header.php';
?>
<div class="content-card form-panel"><h2 class="section-heading mb-4">Update Category</h2>
<?php if($error):?><div class="alert alert-danger"><?= h($error) ?></div><?php endif;?>
<form method="post"><div class="mb-3"><label class="form-label">Category Name *</label><input class="form-control" name="category_name" value="<?= h($category['category_name']) ?>" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= h($category['description']) ?></textarea></div>
<button class="btn btn-primary">Update Category</button> <a href="view_categories.php" class="btn btn-light">Cancel</a></form></div>
<?php require '../footer.php'; ?>
