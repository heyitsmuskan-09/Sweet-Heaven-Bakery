<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['reply' => 'The bakery menu is temporarily unavailable. Please try again.']);
    exit;
}
$conn->set_charset('utf8mb4');

$message = trim($_POST['message'] ?? '');
if ($message === '' || mb_strlen($message) > 250) {
    echo json_encode(['reply' => 'Please enter a short request (up to 250 characters).', 'products' => []]);
    exit;
}

$lower = mb_strtolower($message, 'UTF-8');
$budget = null;
if (preg_match('/(?:under|below|within|upto|up to|less than|budget|₹|rs\.?|rupees)\s*₹?\s*([0-9]{2,6})/iu', $lower, $m)) {
    $budget = (float)$m[1];
} elseif (preg_match('/([0-9]{2,6})\s*(?:rupees|rs|inr)/iu', $lower, $m)) {
    $budget = (float)$m[1];
}

$terms = [];
$groups = [
    'cake' => ['cake','cakes','birthday','anniversary','celebration'],
    'chocolate' => ['chocolate','choco','oreo','fudge','kitkat'],
    'brownie' => ['brownie','brownies'],
    'pastry' => ['pastry','pastries'],
    'cupcake' => ['cupcake','cupcakes'],
    'cookie' => ['cookie','cookies','biscuit'],
    'donut' => ['donut','doughnut'],
    'bread' => ['bread'],
    'swiss roll' => ['swiss roll','roll'],
    'glass cake' => ['glass cake','dessert glass','jar cake']
];
foreach ($groups as $term => $words) {
    foreach ($words as $word) {
        if (mb_strpos($lower, $word) !== false) { $terms[] = $term; break; }
    }
}

$sql = "SELECT product_id, product_name, description, price, quantity, image, category_id FROM product WHERE quantity > 0";
$params = []; $types = '';
if ($budget !== null) { $sql .= " AND price <= ?"; $types .= 'd'; $params[] = $budget; }
$sql .= " ORDER BY price ASC, product_name ASC LIMIT 8";
$stmt = $conn->prepare($sql);
if ($types !== '') $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$all = [];
while ($row = $result->fetch_assoc()) $all[] = $row;
$stmt->close();

$matched = [];
foreach ($all as $row) {
    $haystack = mb_strtolower($row['product_name'].' '.$row['description'], 'UTF-8');
    $match = false;
    foreach ($terms as $term) {
        if (mb_strpos($haystack, $term) !== false) { $match = true; break; }
        if ($term === 'cake' && (int)$row['category_id'] === 1) $match = true;
        if ($term === 'brownie' && (int)$row['category_id'] === 7) $match = true;
        if ($term === 'pastry' && (int)$row['category_id'] === 2) $match = true;
        if ($term === 'cupcake' && (int)$row['category_id'] === 3) $match = true;
        if ($term === 'cookie' && (int)$row['category_id'] === 4) $match = true;
        if ($term === 'bread' && (int)$row['category_id'] === 5) $match = true;
        if ($term === 'donut' && (int)$row['category_id'] === 6) $match = true;
        if ($term === 'swiss roll' && (int)$row['category_id'] === 8) $match = true;
        if ($term === 'glass cake' && (int)$row['category_id'] === 9) $match = true;
    }
    if (!$terms || $match) $matched[] = $row;
}

if (!$matched) {
    $reply = $budget !== null ? 'I could not find an in-stock match within ₹'.number_format($budget,0).'. Try a higher budget or another category.' : 'I could not find an exact match. Try asking for cakes, chocolate, brownies, pastries or cupcakes.';
} else {
    $reply = 'Here are some options from our current menu'.($budget !== null ? ' within your ₹'.number_format($budget,0).' budget' : '').'. Choose Add to put one straight into your cart!';
}

$products = [];
foreach (array_slice($matched, 0, 5) as $row) {
    $products[] = [
        'id' => (int)$row['product_id'],
        'name' => $row['product_name'],
        'price' => (float)$row['price'],
        'image' => $row['image'] ?: 'images/no-image.jpg'
    ];
}
echo json_encode(['reply' => $reply, 'products' => $products], JSON_UNESCAPED_UNICODE);
$conn->close();
?>
