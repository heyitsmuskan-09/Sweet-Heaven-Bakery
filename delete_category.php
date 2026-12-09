<?php
require_once '../db.php';
admin_auth();
$id=(int)($_GET['id']??0);
$check=$conn->prepare("SELECT COUNT(*) FROM product WHERE category_id=?");
$check->bind_param("i",$id);$check->execute();$check->bind_result($used);$check->fetch();$check->close();
if($used>0){header("Location: view_categories.php?used=1");exit;}
$delete=$conn->prepare("DELETE FROM categories WHERE category_id=?");$delete->bind_param("i",$id);$delete->execute();$delete->close();
header("Location: view_categories.php?deleted=1");exit;
