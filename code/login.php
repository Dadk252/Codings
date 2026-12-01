<?php
require_once 'config.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'owner' && $password === '1234') {
        $_SESSION['user'] = ['name' => 'Arnel Abutal Lazo', 'role' => 'Owner'];
        header("Location: dashboard.php");
        exit;
    } elseif ($username === 'staff' && $password === '1234') {
        $_SESSION['user'] = ['name' => 'Store Staff', 'role' => 'Staff'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login. Use owner / 1234 or staff / 1234.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Namtashae StockTrack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2 style="margin-bottom: 4px;">Namtashae StockTrack</h2>
    <p style="font-size: 13px; color: #64748b; margin-bottom: 18px;">
        Namtashae Shoes &amp; Apparel Center &bull; Poblacion, Sagay City
    </p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter owner or staff" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter 1234" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Sign In</button>
    </form>

    <div class="owner-note">
        <strong>Demo Accounts:</strong><br>
        Owner: <code>owner</code> / <code>1234</code><br>
        Staff: <code>staff</code> / <code>1234</code>
    </div>
</div>
</body>
</html>