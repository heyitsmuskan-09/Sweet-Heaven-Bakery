<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$username = "root";
$password = "";
$database = "bakery_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Build URLs from the actual /admin/ folder, so links work from nested pages too.
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$adminMarker = '/admin/';
$markerPos = strpos($scriptPath, $adminMarker);
if ($markerPos !== false) {
    $ADMIN_URL = substr($scriptPath, 0, $markerPos) . $adminMarker;
} else {
    $ADMIN_URL = rtrim(dirname($scriptPath), '/') . '/';
}
$PROJECT_URL = substr($ADMIN_URL, 0, -6);

// Create the category table if it is not already present.
// IDs 1-7 match the category_id values already used by the existing products.
$conn->query("CREATE TABLE IF NOT EXISTS categories (
    category_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$defaultCategories = [
    1 => 'Cakes',
    2 => 'Pastries',
    3 => 'Cupcakes',
    4 => 'Cookies',
    5 => 'Bread',
    6 => 'Donuts',
    7 => 'Brownies'
];
foreach ($defaultCategories as $categoryId => $categoryName) {
    $stmt = $conn->prepare("INSERT IGNORE INTO categories (category_id, category_name) VALUES (?, ?)");
    $stmt->bind_param("is", $categoryId, $categoryName);
    $stmt->execute();
    $stmt->close();
}

// Add order status only when it does not already exist.
$statusCheck = $conn->query("SHOW COLUMNS FROM orders LIKE 'order_status'");
if ($statusCheck && $statusCheck->num_rows === 0) {
    $conn->query("ALTER TABLE orders ADD order_status VARCHAR(30) NOT NULL DEFAULT 'Pending'");
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function admin_auth() {
    if (empty($_SESSION['admin_logged'])) {
        header("Location: " . $GLOBALS['ADMIN_URL'] . "login.php");
        exit;
    }
}
function rupees($amount) {
    return '₹' . number_format((float)$amount, 2);
}
