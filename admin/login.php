<?php
require_once 'db.php';
if (!empty($_SESSION['admin_logged'])) {
    header("Location: " . $ADMIN_URL . "dashboard.php");
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    // Default demo credentials. Change these before using the project online.
    if ($usernameInput === 'admin' && $passwordInput === '12345') {
        session_regenerate_id(true);
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = $usernameInput;
        header("Location: " . $ADMIN_URL . "dashboard.php");
        exit;
    }
    $error = 'Incorrect username or password. Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | Sweet Heaven Bakery</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= h($ADMIN_URL) ?>css/admin_style.css" rel="stylesheet"></head>
<body class="login-screen"><div class="login-card">
<div class="login-brand">SH</div><h1>Welcome Back</h1><p class="sub">Sign in to your bakery admin account</p>
<?php if ($error): ?><div class="alert alert-danger py-2"><?= h($error) ?></div><?php endif; ?>
<form method="post">
<label class="form-label">Username</label><input class="form-control mb-3" type="text" name="username" autocomplete="username" required>
<label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" autocomplete="current-password" required>
<button class="btn btn-primary w-100 py-2" type="submit">Sign In</button>
</form>
<div class="text-center small text-muted mt-4">Sweet Heaven Bakery · Administration</div>
</div></body></html>
