<?php
require_once 'db.php';
$destination = !empty($_SESSION['admin_logged']) ? 'dashboard.php' : 'login.php';
header("Location: " . $ADMIN_URL . $destination);
exit;
