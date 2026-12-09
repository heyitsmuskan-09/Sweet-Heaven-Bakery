<?php
$current = basename($_SERVER['SCRIPT_NAME'] ?? '');
$section = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/products/') !== false ? 'products'
    : (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/categories/') !== false ? 'categories'
    : (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/customers/') !== false ? 'customers'
    : (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/orders/') !== false ? 'orders' : 'dashboard')));
?>
<aside class="sidebar">
    <a class="brand" href="<?= h($ADMIN_URL) ?>dashboard.php">
        <span class="brand-icon">SH</span>
        <span><b>Sweet Heaven</b><small>BAKERY ADMIN</small></span>
    </a>
    <div class="nav-caption">MAIN MENU</div>
    <nav class="side-nav">
        <a class="<?= $section === 'dashboard' ? 'active' : '' ?>" href="<?= h($ADMIN_URL) ?>dashboard.php"><span class="nav-icon">▦</span> Dashboard</a>
        <a class="<?= $section === 'products' ? 'active' : '' ?>" href="<?= h($ADMIN_URL) ?>products/view_products.php"><span class="nav-icon">▣</span> Products</a>
        <a class="<?= $section === 'categories' ? 'active' : '' ?>" href="<?= h($ADMIN_URL) ?>categories/view_categories.php"><span class="nav-icon">▤</span> Categories</a>
        <a class="<?= $section === 'customers' ? 'active' : '' ?>" href="<?= h($ADMIN_URL) ?>customers/view_customers.php"><span class="nav-icon">♙</span> Customers</a>
        <a class="<?= $section === 'orders' ? 'active' : '' ?>" href="<?= h($ADMIN_URL) ?>orders/view_orders.php"><span class="nav-icon">▧</span> Orders</a>
    </nav>
    <div class="sidebar-bottom">
        <div class="sidebar-note">Manage your bakery, one sweet detail at a time.</div>
        <a href="<?= h($ADMIN_URL) ?>logout.php"><span class="nav-icon">↪</span> Sign out</a>
    </div>
</aside>
