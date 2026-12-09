<?php
require_once __DIR__ . '/db.php';
admin_auth();
$pageTitle = $pageTitle ?? 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Sweet Heaven Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= h($ADMIN_URL) ?>css/admin_style.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/sidebar.php'; ?>
<div class="main-area">
    <header class="top-header">
        <div>
            <div class="eyebrow">SWEET HEAVEN BAKERY</div>
            <h1><?= h($pageTitle) ?></h1>
        </div>
        <div class="admin-profile">
            <div class="avatar"><?= strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1)) ?></div>
            <div class="profile-copy"><strong><?= h($_SESSION['admin_user'] ?? 'Admin') ?></strong><small>Administrator</small></div>
            <a class="btn btn-sm btn-outline-dark ms-2" href="<?= h($ADMIN_URL) ?>logout.php">Log out</a>
        </div>
    </header>
    <section class="page-content">
