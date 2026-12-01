<?php
require_once 'config.php';
requireLogin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newItem = [
        'code'     => strtoupper(trim($_POST['code'])),
        'name'     => trim($_POST['name']),
        'category' => trim($_POST['category']),
        'variant'  => trim($_POST['variant']),
        'price'    => (float)$_POST['price'],
        'stock'    => (int)$_POST['stock'],
        'reorder'  => (int)$_POST['reorder']
    ];
    $_SESSION['inventory'][] = $newItem;
    $msg = "Product '{$newItem['name']}' ({$newItem['variant']}) added to inventory.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Namtashae StockTrack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div class="brand">
        Namtashae StockTrack
        <span>Shoes &amp; Apparel Inventory System</span>
    </div>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="inventory.php">Inventory List</a>
        <a href="add_item.php" class="active">Add Product</a>
        <a href="transactions.php">Stock-In / Out</a>
        <a href="reports.php">Owner Report</a>
        <a href="login.php?logout=1" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <h1>Add New Store Item</h1>
        <p>Register footwear, clothing, textiles, or leather goods with exact size/color variants</p>
    </div>

    <div class="panel">
        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Item Code</label>
                    <input type="text" name="code" placeholder="e.g., FW-003" required>
                </div>
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" placeholder="e.g., Running Shoes" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Footwear">Footwear</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Textiles">Textiles</option>
                        <option value="Leather Goods">Leather Goods</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Size / Color Variant</label>
                    <input type="text" name="variant" placeholder="e.g., Black / Size 42" required>
                </div>
                <div class="form-group">
                    <label>Unit Price (&#8369;)</label>
                    <input type="number" step="0.01" name="price" placeholder="1200.00" required>
                </div>
                <div class="form-group">
                    <label>Initial Stock Quantity</label>
                    <input type="number" name="stock" min="0" value="10" required>
                </div>
                <div class="form-group">
                    <label>Low-Stock Alert Threshold</label>
                    <input type="number" name="reorder" min="1" value="5" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Save Product Record</button>
        </form>

        <div class="owner-note">
            <strong>How this screen helps the owner:</strong> Standardizes item encoding by category, size, and color so mixed merchandise is neatly organized and automatically triggers alerts when stock drops below the reorder threshold.
        </div>
    </div>
</div>
</body>
</html>