<?php
session_start();

$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$_SESSION['cart'] = $_SESSION['cart'] ?? [];
$_SESSION['wishlist'] = $_SESSION['wishlist'] ?? [];

$conn->query("CREATE TABLE IF NOT EXISTS product (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255)
)");

$check = $conn->query("SELECT COUNT(*) AS total FROM product");
$count = (int)$check->fetch_assoc()['total'];
if ($count === 0) {
    $conn->query("INSERT INTO product (category_id, product_name, description, price, quantity, image) VALUES
    (1,'Chocolate Cake','Rich chocolate cake',550,10,'images/chocolate.jpg'),
    (1,'Red Velvet Cake','Soft red velvet cake',650,10,'images/redvelvet.jpg'),
    (1,'Vanilla Cake','Classic vanilla cake',450,10,'images/vanilla.jpg'),
    (2,'Chocolate Pastry','Chocolate cream pastry',80,20,'images/pastry.jpg'),
    (2,'Pineapple Pastry','Pineapple cream pastry',70,20,'images/pineapple.jpg'),
    (3,'Chocolate Cupcake','Chocolate cupcake',60,20,'images/cupcake.jpg'),
    (3,'Vanilla Cupcake','Vanilla cupcake',50,20,'images/vanilla_cupcake.jpg'),
    (3,'Strawberry Cupcake','Strawberry cupcake',65,20,'images/strawberry.jpg'),
    (4,'Chocolate Cookies','Chocolate cookies',120,15,'images/cookies.jpg'),
    (4,'Butter Cookies','Crispy butter cookies',100,15,'images/butter.jpg'),
    (5,'Milk Bread','Fresh milk bread',50,20,'images/bread.jpg'),
    (6,'Chocolate Donut','Chocolate donut',70,20,'images/donut.jpg'),
    (6,'Strawberry Donut','Strawberry donut',80,20,'images/strawberry_donut.jpg'),
    (7,'Chocolate Brownie','Chocolate brownie',90,15,'images/brownie.jpg')");
}


// Add the new products without duplicates, even if the product table already has records.
$newProducts = [
    [1, 'Black Forest Cake', 'Classic chocolate sponge layered with cream and cherries.', 650, 10, 'images/black_forest_cake.jpg'],
    [1, 'Pineapple Cake', 'Light vanilla sponge with pineapple pieces and fresh cream.', 550, 10, 'images/pineapple_cake.jpg'],
    [1, 'Butterscotch Cake', 'Soft cake finished with caramel cream and crunchy praline.', 600, 10, 'images/butterscotch_cake.jpg'],
    [1, 'Vanilla Fresh Cream Cake', 'A delicate vanilla sponge layered with smooth fresh cream.', 500, 10, 'images/vanilla_fresh_cream_cake.jpg'],
    [1, 'KitKat Cake', 'Chocolate cake decorated with chocolate ganache and KitKat pieces.', 750, 10, 'images/kitkat_cake.jpg'],
    [7, 'Walnut Brownie', 'Rich chocolate brownie topped with crunchy walnuts.', 120, 15, 'images/walnut_brownie.jpg'],
    [7, 'Fudge Brownie', 'A dense brownie with a soft, indulgent fudgy centre.', 110, 15, 'images/fudge_brownie.jpg'],
    [7, 'Oreo Brownie', 'Chocolate brownie topped with Oreo cookie pieces.', 130, 15, 'images/oreo_brownie.jpg'],
    [6, 'Strawberry Donut', 'A soft donut finished with sweet strawberry glaze.', 80, 20, 'images/strawberry_donut.jpg'],
    [6, 'Oreo Donut', 'A fluffy donut topped with chocolate and crushed Oreo cookies.', 90, 20, 'images/oreo_donut.jpg'],
    [6, 'Chocolate Donut', 'A soft donut finished with a smooth chocolate coating.', 70, 20, 'images/chocolate_donut.jpg'],
    [8, 'Chocolate Swiss Roll', 'A tender chocolate sponge rolled with smooth chocolate cream.', 140, 15, 'images/chocolate_swiss_roll.jpg'],
    [8, 'Vanilla Swiss Roll', 'A light vanilla sponge rolled with a delicate cream filling.', 130, 15, 'images/vanilla_swiss_roll.jpg'],
    [9, 'Oreo Glass Cake', 'Layers of chocolate cake, cream and Oreo cookie crumbs in a dessert glass.', 150, 15, 'images/oreo_glass_cake.jpg'],
    [9, 'Biscoff Glass Cake', 'Creamy layered dessert with caramelised biscuit crumbs and Biscoff topping.', 170, 15, 'images/biscoff_glass_cake.jpg']
];

$insertProduct = $conn->prepare(
    "INSERT INTO product (category_id, product_name, description, price, quantity, image)
     SELECT ?, ?, ?, ?, ?, ?
     WHERE NOT EXISTS (SELECT 1 FROM product WHERE product_name = ?)"
);
if ($insertProduct) {
    foreach ($newProducts as $product) {
        [$newCategory, $newName, $newDescription, $newPrice, $newQuantity, $newImage] = $product;
        $insertProduct->bind_param("issdiss", $newCategory, $newName, $newDescription, $newPrice, $newQuantity, $newImage, $newName);
        $insertProduct->execute();
    }
    $insertProduct->close();
}
$conn->query("UPDATE product SET image = 'images/chocolate_donut.jpg' WHERE product_name = 'Chocolate Donut'");


// Convert older cart entries to the same format used by this menu and cart.php.
foreach ($_SESSION['cart'] as $oldId => $oldItem) {
    if (!is_array($oldItem) || !isset($oldItem['qty'])) {
        $oldQty = is_array($oldItem) ? (int)($oldItem['qty'] ?? 1) : (int)$oldItem;
        $oldQty = max(1, $oldQty);
        $oldStmt = $conn->prepare("SELECT product_name, price FROM product WHERE product_id = ?");
        $oldStmt->bind_param("i", $oldId);
        $oldStmt->execute();
        $oldProduct = $oldStmt->get_result()->fetch_assoc();
        if ($oldProduct) {
            $_SESSION['cart'][$oldId] = ['name' => $oldProduct['product_name'], 'price' => $oldProduct['price'], 'qty' => $oldQty];
        } else {
            unset($_SESSION['cart'][$oldId]);
        }
        $oldStmt->close();
    }
}

$categories = [0 => "All Products", 1 => "Cakes", 2 => "Pastries", 3 => "Cupcakes", 4 => "Cookies", 5 => "Bread", 6 => "Donuts", 7 => "Brownies", 8 => "Swiss Rolls", 9 => "Glass Cakes"];
$icons = [0 => "bi-grid", 1 => "bi-cake2", 2 => "bi-cup-hot", 3 => "bi-stars", 4 => "bi-circle-square", 5 => "bi-basket", 6 => "bi-circle", 7 => "bi-box", 8 => "bi-arrow-repeat", 9 => "bi-cup"];
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
if (!isset($categories[$category_id])) $category_id = 0;

// Handle logout on this page so a missing logout.php does not cause a 404.
if (isset($_GET['logout'])) {
    unset($_SESSION['customer_id'], $_SESSION['cust_id'], $_SESSION['customer_name'], $_SESSION['name'], $_SESSION['customer_address'], $_SESSION['address']);
    session_write_close();
    header('Location: index.php');
    exit();
}

// Add the selected quantity to the session cart.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (int)($_POST['product_id'] ?? 0);
    $requestedQty = max(1, (int)($_POST['qty'] ?? 1));

    $stmt = $conn->prepare("SELECT product_id, product_name, price, quantity FROM product WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();

    if ($item && (int)$item['quantity'] > 0) {
        $alreadyInCart = isset($_SESSION['cart'][$id]) ? (int)$_SESSION['cart'][$id]['qty'] : 0;
        $availableToAdd = max(0, (int)$item['quantity'] - $alreadyInCart);
        $qtyToAdd = min($requestedQty, $availableToAdd);

        if ($qtyToAdd > 0) {
            unset($_SESSION['bill_order_id']);
            if (!isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] = ['name' => $item['product_name'], 'price' => $item['price'], 'qty' => $qtyToAdd];
            } else {
                $_SESSION['cart'][$id]['qty'] += $qtyToAdd;
            }
            $_SESSION['cart_message'] = $qtyToAdd . " item(s) added to your cart.";
        } else {
            $_SESSION['cart_message'] = "You have already added the available stock to your cart.";
        }
    }
    header("Location: menu.php?category=" . $category_id);
    exit();
}

if (isset($_GET['wish'])) {
    $id = (int)$_GET['wish'];
    $stmt = $conn->prepare("SELECT product_id FROM product WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        if (in_array($id, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'] = array_values(array_diff($_SESSION['wishlist'], [$id]));
        } else {
            $_SESSION['wishlist'][] = $id;
        }
    }
    header("Location: menu.php?category=" . $category_id);
    exit();
}

if (isset($_GET['wishlist'])) {
    $wishlistIds = array_values(array_filter(array_map('intval', $_SESSION['wishlist'])));
    if (count($wishlistIds) > 0) {
        $idList = implode(',', $wishlistIds);
        $result = $conn->query("SELECT * FROM product WHERE product_id IN ($idList) ORDER BY product_name");
    } else {
        $result = $conn->query("SELECT * FROM product WHERE 1=0");
    }
} elseif ($category_id === 0) {
    $result = $conn->query("SELECT * FROM product ORDER BY category_id, product_name");
} else {
    $stmt = $conn->prepare("SELECT * FROM product WHERE category_id = ? ORDER BY product_name");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
}
$cartCount = 0;
foreach ($_SESSION['cart'] as $cartItem) {
    $cartCount += is_array($cartItem) ? (int)($cartItem['qty'] ?? 0) : (int)$cartItem;
}
$cartMessage = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);

// Customer details: use session values, then fetch from customer table if customer ID is stored.
$customerName = $_SESSION['customer_name'] ?? $_SESSION['name'] ?? '';
$customerAddress = $_SESSION['customer_address'] ?? $_SESSION['address'] ?? '';
$customerId = $_SESSION['customer_id'] ?? $_SESSION['cust_id'] ?? null;
$tableCheck = $conn->query("SHOW TABLES LIKE 'customer'");
if ($tableCheck && $tableCheck->num_rows > 0 && $customerId !== null) {
    $columnResult = $conn->query("SHOW COLUMNS FROM customer");
    $customerColumns = [];
    if ($columnResult) {
        while ($column = $columnResult->fetch_assoc()) $customerColumns[] = $column['Field'];
    }
    $idColumn = null;
    foreach (['customer_id', 'cust_id', 'id'] as $candidate) {
        if (in_array($candidate, $customerColumns, true)) { $idColumn = $candidate; break; }
    }
    $nameColumn = null;
    foreach (['customer_name', 'name', 'cust_name', 'full_name'] as $candidate) {
        if (in_array($candidate, $customerColumns, true)) { $nameColumn = $candidate; break; }
    }
    $addressColumn = null;
    foreach (['address', 'customer_address', 'cust_address'] as $candidate) {
        if (in_array($candidate, $customerColumns, true)) { $addressColumn = $candidate; break; }
    }
    if ($idColumn && ($nameColumn || $addressColumn)) {
        $selectParts = [];
        if ($nameColumn) $selectParts[] = "`$nameColumn` AS customer_name";
        if ($addressColumn) $selectParts[] = "`$addressColumn` AS customer_address";
        $sql = "SELECT " . implode(', ', $selectParts) . " FROM customer WHERE `$idColumn` = ? LIMIT 1";
        $customerStmt = $conn->prepare($sql);
        if ($customerStmt) {
            $customerStmt->bind_param("i", $customerId);
            $customerStmt->execute();
            $customerRow = $customerStmt->get_result()->fetch_assoc();
            if ($customerRow) {
                if (!empty($customerRow['customer_name'])) $customerName = $customerRow['customer_name'];
                if (!empty($customerRow['customer_address'])) $customerAddress = $customerRow['customer_address'];
            }
            $customerStmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Bakery | Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *{box-sizing:border-box}
        :root{--brown:#713f37;--brown-dark:#512d27;--tan:#bd8a67;--cream:#faf7f5;--line:#eee4df;--muted:#8b7a72}
        body{margin:0;font-family:'Segoe UI',Arial,sans-serif;background:var(--cream);color:#302522}
        .topbar{background:rgba(255,255,255,.96);backdrop-filter:blur(12px);padding:16px 4%;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;box-shadow:0 4px 20px rgba(50,30,25,.07);position:sticky;top:0;z-index:1000;border-bottom:1px solid #f3ece7}
        .brand-wrap{display:flex;flex-direction:column;gap:4px}.brand{text-decoration:none;color:var(--brown);font-size:25px;font-weight:800;letter-spacing:-.7px;line-height:1.15}.brand span{color:var(--tan)}.customer-info{font-size:12px;line-height:1.5;color:#806a60;max-width:360px;overflow-wrap:anywhere}.customer-info strong{color:#4f342d}.customer-info .customer-address{display:block}
        .top-links{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.top-links a{text-decoration:none;color:#51413b;padding:10px 13px;border-radius:10px;font-size:14px;font-weight:650;transition:.2s}.top-links a:hover{background:#f5ebe6;color:var(--brown)}.top-links .cart-link{background:var(--brown);color:#fff}.top-links .cart-link:hover{background:var(--brown-dark);color:#fff}
        .layout{display:flex;align-items:stretch;min-height:calc(100vh - 75px)}
        .sidebar{width:230px;min-width:230px;background:#fff;padding:28px 16px;border-right:1px solid var(--line)}.sidebar-title{font-size:11px;text-transform:uppercase;letter-spacing:1.7px;color:#9b8277;font-weight:800;padding:0 12px;margin-bottom:17px}
        .sidebar a{display:flex;align-items:center;gap:12px;padding:13px 14px;margin-bottom:7px;border-radius:11px;text-decoration:none;color:#675650;font-size:14px;font-weight:600;transition:.2s}.sidebar a i{font-size:18px;width:22px;text-align:center}.sidebar a:hover,.sidebar a.active{background:#f5e9e3;color:var(--brown)}.sidebar a.active{font-weight:800;box-shadow:inset 3px 0 var(--brown)}
        .main{flex:1;min-width:0;padding:30px}
        .banner{position:relative;overflow:hidden;background:linear-gradient(120deg,#ead5c7,#fbf1e9 65%,#f2e3d7);padding:36px;border-radius:20px;margin-bottom:29px;border:1px solid #ead8cc;box-shadow:0 8px 24px rgba(90,55,40,.04)}.banner:after{content:'✦';position:absolute;right:36px;top:18px;font-size:100px;color:rgba(113,63,55,.08)}.banner-label{display:inline-block;font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:#865b49;margin-bottom:10px}.banner h1{margin:0 0 10px;font-size:clamp(27px,3vw,38px);color:#4f2e27;font-weight:800}.banner p{margin:0;color:#745c51;font-size:15px;line-height:1.7;max-width:510px}
        .section-heading{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:20px}.section-heading h2{font-size:22px;font-weight:800;margin:0;color:#3f2b26}.section-heading p{margin:5px 0 0;color:var(--muted);font-size:13px}
        .products{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}.product-card{background:#fff;border:1px solid #eee6e1;border-radius:17px;overflow:hidden;position:relative;transition:transform .25s,box-shadow .25s;display:flex;flex-direction:column;min-width:0;box-shadow:0 3px 12px rgba(70,42,32,.025)}.product-card:hover{transform:translateY(-5px);box-shadow:0 14px 32px rgba(70,42,32,.11)}
        .image-wrap{width:100%;height:210px;background:#f0e7e0;overflow:hidden}.product-image{display:block;width:100%;height:100%;object-fit:cover;transition:transform .35s}.product-card:hover .product-image{transform:scale(1.045)}
        .heart{position:absolute;top:12px;right:12px;width:40px;height:40px;border-radius:50%;background:#fff;box-shadow:0 3px 12px rgba(0,0,0,.12);display:flex;align-items:center;justify-content:center;text-decoration:none;color:var(--brown);font-size:19px;z-index:2;transition:.2s}.heart:hover{background:var(--brown);color:#fff}.heart.selected{color:#b33d50}
        .details{padding:18px;display:flex;flex-direction:column;flex:1}.details h3{margin:8px 0;font-size:17px;line-height:1.4;font-weight:750;color:#3d2c27}.description{font-size:13px;line-height:1.6;color:#85766e;margin:0 0 10px;min-height:21px}.price{font-size:23px;font-weight:850;color:var(--brown)}.stock{font-size:12px;color:#36764a;margin-top:5px}.stock.out{color:#b13f45}
        .actions{display:flex;gap:9px;margin-top:auto;padding-top:17px}.actions button{display:inline-flex;align-items:center;justify-content:center;gap:7px;width:100%;text-align:center;padding:11px 8px;border-radius:10px;font-size:12px;font-weight:800;letter-spacing:.25px;transition:.2s}.add-btn{background:var(--brown);color:#fff;border:1px solid var(--brown)}.add-btn:hover{background:var(--brown-dark);border-color:var(--brown-dark)}.sold-btn{background:#f0eeec;color:#958780;border:1px solid #e6dfda;cursor:not-allowed}
        .quantity-row{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:14px}.qty-label{font-size:12px;font-weight:700;color:#77665e}.qty-control{display:inline-flex;align-items:center;gap:0;border:1px solid #e5d7cf;border-radius:10px;overflow:hidden;background:#fff;height:36px}.qty-input{width:76px;height:34px;border:0;text-align:center;font-size:14px;font-weight:800;color:#3d2c27;outline:none;background:#fff;appearance:auto}.qty-input::-webkit-outer-spin-button,.qty-input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
        .qty-step{width:32px;height:34px;border:0;background:#f5ebe6;color:var(--brown);font-size:20px;font-weight:800;cursor:pointer}.qty-step:hover{background:#ead5c7}.qty-step:disabled{opacity:.4;cursor:not-allowed}
        .empty{background:#fff;border:1px solid var(--line);padding:45px 20px;border-radius:16px;text-align:center}.empty i{font-size:40px;color:#a7897c}.empty h3{font-size:20px;margin:15px 0 8px;color:#4f342d}.empty p{color:var(--muted);font-size:14px;margin:0}.alert{border-radius:12px}
        @media(max-width:1200px){.products{grid-template-columns:repeat(2,minmax(0,1fr))}.main{padding:22px}}
        @media(max-width:767px){.topbar{padding:14px 18px}.brand{font-size:22px}.customer-info{font-size:11px;max-width:100%}.top-links{gap:4px}.top-links a{padding:8px;font-size:12px}.layout{display:block}.sidebar{width:100%;min-width:0;padding:13px;display:flex;align-items:center;gap:7px;overflow-x:auto;border-right:0;border-bottom:1px solid var(--line)}.sidebar-title{display:none}.sidebar a{flex-shrink:0;margin:0;padding:10px 12px;gap:7px;white-space:nowrap}.sidebar a.active{box-shadow:inset 0 -3px var(--brown)}.main{padding:18px 13px}.banner{padding:25px 20px;margin-bottom:23px}.banner p{font-size:13px}.products{gap:13px}.image-wrap{height:160px}.details{padding:13px}.details h3{font-size:15px}.description{font-size:12px}.price{font-size:20px}.actions button{font-size:11px;padding:10px 5px}.quantity-row{align-items:flex-start;flex-direction:column;gap:7px}}
        @media(max-width:420px){.products{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.image-wrap{height:125px}.details{padding:10px}.details h3{font-size:14px}.description{font-size:11px}.price{font-size:18px}.stock{font-size:11px}.actions button{font-size:10px;gap:4px}.qty-input{width:70px}.quantity-row{margin-top:10px}}

        /* Sweet AI assistant */
        .ai-launch{position:fixed;right:24px;bottom:24px;z-index:1100;border:0;border-radius:999px;background:var(--brown);color:#fff;padding:14px 20px;font-weight:800;box-shadow:0 8px 24px rgba(60,35,28,.25)}
        .ai-launch:hover{background:var(--brown-dark)}
        .ai-panel{position:fixed;right:24px;bottom:88px;width:min(380px,calc(100vw - 28px));height: min(540px,calc(100vh - 125px));z-index:1101;background:#fff;border:1px solid #eadbd3;border-radius:18px;box-shadow:0 18px 55px rgba(45,28,22,.22);display:none;overflow:hidden}
        .ai-panel.open{display:flex;flex-direction:column}
        .ai-head{background:var(--brown);color:#fff;padding:15px 17px;display:flex;justify-content:space-between;align-items:center}
        .ai-head strong{font-size:16px}.ai-head small{display:block;color:#f4dfd5;font-size:11px;margin-top:3px}
        .ai-close{border:0;background:transparent;color:#fff;font-size:24px;line-height:1}
        .ai-messages{padding:14px;overflow:auto;flex:1;background:#fcf8f5}
        .ai-msg{max-width:92%;padding:10px 12px;border-radius:13px;margin-bottom:10px;font-size:13px;line-height:1.5;white-space:pre-wrap}
        .ai-msg.bot{background:#fff;border:1px solid #eee2dc;color:#4b3831}.ai-msg.user{background:#713f37;color:#fff;margin-left:auto}
        .ai-products{display:grid;gap:9px;margin:8px 0 12px}.ai-product{display:flex;gap:10px;align-items:center;background:#fff;border:1px solid #eee2dc;border-radius:12px;padding:8px}
        .ai-product img{width:58px;height:58px;object-fit:cover;border-radius:9px;background:#f3e9e3}.ai-product div{min-width:0;flex:1}.ai-product b{display:block;font-size:12px;color:#392923}.ai-product span{font-size:12px;color:var(--brown);font-weight:800}.ai-product button{border:0;border-radius:8px;background:var(--brown);color:#fff;padding:7px 9px;font-size:11px;font-weight:700}
        .ai-form{display:flex;gap:8px;padding:12px;border-top:1px solid #eee2dc;background:#fff}.ai-form input{flex:1;min-width:0;border:1px solid #e5d7cf;border-radius:10px;padding:10px;font-size:13px;outline-color:#bd8a67}.ai-form button{border:0;border-radius:10px;background:var(--brown);color:#fff;padding:0 14px;font-weight:800}
        .ai-hints{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}.ai-hints button{border:1px solid #e4d4ca;background:#fff;color:#68483e;border-radius:20px;padding:6px 9px;font-size:11px}
        @media(max-width:767px){.ai-launch{right:14px;bottom:14px}.ai-panel{right:14px;bottom:75px}}
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand-wrap">
        <a href="menu.php" class="brand">SWEET <span>BAKERY.</span></a>
        <div class="customer-info">
            <strong><i class="bi bi-person-circle"></i> <?= htmlspecialchars($customerName !== '' ? $customerName : 'Customer') ?></strong>
            <span class="customer-address"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($customerAddress !== '' ? $customerAddress : 'Address not available') ?></span>
        </div>
    </div>
    <nav class="top-links">
        <a href="menu.php"><i class="bi bi-grid"></i> Menu</a>
        <a href="cart.php" class="cart-link"><i class="bi bi-bag"></i> Cart (<?= $cartCount ?>)</a>
        <a href="wishlist.php"><i class="bi bi-heart"></i> Wishlist (<?= count($_SESSION['wishlist']) ?>)</a>
        <a href="menu.php?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
</header>
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-title">Shop by category</div>
        <?php foreach ($categories as $id => $name): ?>
            <a href="menu.php?category=<?= $id ?>" class="<?= $category_id === $id ? 'active' : '' ?>">
                <i class="bi <?= $icons[$id] ?>"></i><?= htmlspecialchars($name) ?>
            </a>
        <?php endforeach; ?>
    </aside>
    <main class="main">
        <div class="banner">
            <span class="banner-label">Freshly baked, thoughtfully made</span>
            <h1><?= isset($_GET['wishlist']) ? 'My Wishlist' : htmlspecialchars($categories[$category_id]) ?></h1>
            <p>Discover our freshly baked treats, crafted with care and made to bring something special to your day.</p>
        </div>
        <?php if ($cartMessage !== ''): ?>
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($cartMessage) ?>
            </div>
        <?php endif; ?>
        <div class="section-heading">
            <div><h2>Our Collection</h2><p>Find your favourites, freshly prepared for you.</p></div>
        </div>
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="products">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <a class="heart <?= in_array((int)$row['product_id'], $_SESSION['wishlist']) ? 'selected' : '' ?>"
                           href="menu.php?category=<?= $category_id ?>&wish=<?= (int)$row['product_id'] ?>"
                           title="Add to wishlist" aria-label="Add to wishlist">
                            <i class="bi <?= in_array((int)$row['product_id'], $_SESSION['wishlist']) ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                        </a>
                        <div class="image-wrap">
                            <img class="product-image" src="<?= htmlspecialchars($row['image'] ?? '') ?>"
                                 alt="<?= htmlspecialchars($row['product_name']) ?>" onerror="this.style.display='none'">
                        </div>
                        <div class="details">
                            <div class="price">₹<?= number_format((float)$row['price'], 2) ?></div>
                            <h3><?= htmlspecialchars($row['product_name']) ?></h3>
                            <p class="description">
                                <?php
                                $professionalDescriptions = [
                                    'Chocolate Cake' => 'A rich, moist chocolate sponge layered with smooth chocolate cream.',
                                    'Red Velvet Cake' => 'A soft red velvet sponge finished with a delicate, creamy frosting.',
                                    'Vanilla Cake' => 'A light vanilla sponge with a smooth, classic cream finish.',
                                    'Chocolate Pastry' => 'A soft pastry layered with rich chocolate cream.',
                                    'Pineapple Pastry' => 'A light, fluffy pastry with refreshing pineapple flavour.',
                                    'Chocolate Cupcake' => 'A freshly baked cupcake topped with smooth chocolate frosting.',
                                    'Vanilla Cupcake' => 'A soft vanilla cupcake with a delicate, creamy topping.',
                                    'Strawberry Cupcake' => 'A fluffy cupcake with a sweet strawberry-inspired finish.',
                                    'Chocolate Cookies' => 'Crisp, golden cookies with delicious chocolate flavour.',
                                    'Butter Cookies' => 'Classic buttery cookies baked to a delicate, crisp texture.',
                                    'Milk Bread' => 'Soft, freshly baked bread with a mild milky flavour.',
                                    'Chocolate Donut' => 'A soft, fluffy donut finished with a smooth chocolate coating.',
                                    'Strawberry Donut' => 'A fluffy donut topped with a sweet strawberry glaze.',
                                    'Chocolate Brownie' => 'A dense, fudgy brownie with a rich chocolate taste.',
                                    'Black Forest Cake' => 'Classic chocolate sponge layered with fresh cream and cherries.',
                                    'Pineapple Cake' => 'Light vanilla sponge with pineapple pieces and fresh cream.',
                                    'Butterscotch Cake' => 'Soft cake finished with caramel cream and crunchy praline.',
                                    'Vanilla Fresh Cream Cake' => 'A delicate vanilla sponge layered with smooth fresh cream.',
                                    'KitKat Cake' => 'Chocolate cake decorated with chocolate ganache and KitKat pieces.',
                                    'Walnut Brownie' => 'Rich chocolate brownie topped with crunchy walnuts.',
                                    'Fudge Brownie' => 'A dense brownie with a soft, indulgent fudgy centre.',
                                    'Oreo Brownie' => 'Chocolate brownie topped with Oreo cookie pieces.',
                                    'Oreo Donut' => 'A fluffy donut topped with chocolate and crushed Oreo cookies.',
                                    'Chocolate Swiss Roll' => 'A tender chocolate sponge rolled with smooth chocolate cream.',
                                    'Vanilla Swiss Roll' => 'A light vanilla sponge rolled with a delicate cream filling.',
                                    'Oreo Glass Cake' => 'Layers of chocolate cake, cream and Oreo cookie crumbs in a dessert glass.',
                                    'Biscoff Glass Cake' => 'Creamy layered dessert with caramelised biscuit crumbs and Biscoff topping.'
                                ];
                                $description = $professionalDescriptions[$row['product_name']] ?? ($row['description'] ?? 'Freshly prepared with quality ingredients.');
                                echo htmlspecialchars($description);
                                ?>
                            </p>
                            <div class="stock <?= (int)$row['quantity'] > 0 ? '' : 'out' ?>">
                                <?php if ((int)$row['quantity'] > 0): ?>
                                    <i class="bi bi-check-circle"></i> In stock: <?= (int)$row['quantity'] ?>
                                <?php else: ?>
                                    <i class="bi bi-x-circle"></i> Out of stock
                                <?php endif; ?>
                            </div>
                            <?php if ((int)$row['quantity'] > 0): ?>
                                <form method="post" action="menu.php?category=<?= $category_id ?>" class="cart-form">
                                    <input type="hidden" name="product_id" value="<?= (int)$row['product_id'] ?>">
                                    <div class="quantity-row">
                                        <span class="qty-label">Select quantity</span>
                                        <div class="qty-control">
                                            <button type="button" class="qty-step" onclick="changeMenuQty(this, -1)" aria-label="Decrease quantity">−</button>
                                            <input class="qty-input" type="number" name="qty" value="1" min="1" max="<?= (int)$row['quantity'] ?>" inputmode="numeric" aria-label="Quantity" required>
                                            <button type="button" class="qty-step" onclick="changeMenuQty(this, 1)" aria-label="Increase quantity">+</button>
                                        </div>
                                    </div>
                                    <div class="actions">
                                        <button type="submit" name="add_to_cart" value="1" class="add-btn"><i class="bi bi-bag-plus"></i> ADD TO CART</button>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="actions"><button type="button" class="sold-btn" disabled>SOLD OUT</button></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty"><i class="bi bi-basket"></i><h3>No products available</h3><p>There are currently no products in this category. Please check back later.</p></div>
        <?php endif; ?>
    </main>
</div>

<button class="ai-launch" type="button" id="aiLaunch"><i class="bi bi-stars me-1"></i> Ask Sweet AI</button>
<section class="ai-panel" id="aiPanel" aria-label="Sweet Bakery Assistant">
    <div class="ai-head"><div><strong><i class="bi bi-stars me-1"></i> Ask Sweet AI</strong><small>Smart product recommendations</small></div><button class="ai-close" type="button" id="aiClose" aria-label="Close">&times;</button></div>
    <div class="ai-messages" id="aiMessages">
        <div class="ai-msg bot">Hi! Welcome to Sweet Bakery. 💗 Tell me your budget, favourite flavour or occasion, and I’ll suggest products from our menu.</div>
        <div class="ai-hints"><button type="button" data-prompt="Suggest cakes under 500">Cakes under ₹500</button><button type="button" data-prompt="I love chocolate">Chocolate treats</button><button type="button" data-prompt="Suggest birthday cake">Birthday cakes</button></div>
    </div>
    <form class="ai-form" id="aiForm"><input id="aiInput" type="text" maxlength="250" placeholder="Ask for a cake or budget..." required><button type="submit" aria-label="Send"><i class="bi bi-send-fill"></i></button></form>
</section>
<script>
(function(){
 const panel=document.getElementById('aiPanel'), launch=document.getElementById('aiLaunch'), close=document.getElementById('aiClose');
 const messages=document.getElementById('aiMessages'), form=document.getElementById('aiForm'), input=document.getElementById('aiInput');
 launch.addEventListener('click',()=>panel.classList.toggle('open')); close.addEventListener('click',()=>panel.classList.remove('open'));
 function addMessage(text,kind){const el=document.createElement('div');el.className='ai-msg '+kind;el.textContent=text;messages.appendChild(el);messages.scrollTop=messages.scrollHeight;return el;}
 async function ask(query){if(!query.trim())return;addMessage(query,'user');input.value='';const loading=addMessage('Checking our fresh menu for you...','bot');
  try{const response=await fetch('assistant.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'message='+encodeURIComponent(query)});const data=await response.json();loading.remove();addMessage(data.reply||'Sorry, I could not find a suggestion. Please try again.','bot');
   if(data.products&&data.products.length){const wrap=document.createElement('div');wrap.className='ai-products';data.products.forEach(p=>{const card=document.createElement('div');card.className='ai-product';const img=document.createElement('img');img.src=p.image;img.alt=p.name;img.onerror=()=>img.style.display='none';const info=document.createElement('div');const name=document.createElement('b');name.textContent=p.name;const price=document.createElement('span');price.textContent='₹'+Number(p.price).toFixed(2);info.append(name,price);const add=document.createElement('form');add.method='post';add.action='menu.php';add.innerHTML='<input type="hidden" name="product_id"><input type="hidden" name="qty" value="1"><button type="submit" name="add_to_cart" value="1">Add</button>';add.querySelector('[name="product_id"]').value=p.id;card.append(img,info,add);wrap.appendChild(card);});messages.appendChild(wrap);messages.scrollTop=messages.scrollHeight;}
  }catch(e){loading.textContent='Could not connect right now. Please try again.';}
 }
 form.addEventListener('submit',e=>{e.preventDefault();ask(input.value);});
 document.querySelectorAll('.ai-hints button').forEach(b=>b.addEventListener('click',()=>ask(b.dataset.prompt)));
})();
</script>

<script>
function changeMenuQty(button, change) {
    const input = button.parentElement.querySelector('.qty-input');
    const min = parseInt(input.min || '1', 10);
    const max = parseInt(input.max || '999', 10);
    let value = parseInt(input.value || '1', 10);
    value = Math.min(max, Math.max(min, value + change));
    input.value = value;
}
document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', () => {
        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '999', 10);
        let value = parseInt(input.value || '1', 10);
        input.value = Math.min(max, Math.max(min, value));
    });
});
</script>
</body>
</html>
