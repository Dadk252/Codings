<?php
require_once 'config.php';
requireLogin();

$search = strtolower(trim($_GET['q'] ?? ''));
$catFilter = $_GET['cat'] ?? 'All';

$filtered = array_filter($_SESSION['inventory'], function ($item) use ($search, $catFilter) {
    $matchesCat = ($catFilter === 'All' || $item['category'] === $catFilter);
    $matchesSearch = ($search === '' ||
        strpos(strtolower($item['code']), $search) !== false ||
        strpos(strtolower($item['name']), $search) !== false ||
        strpos(strtolower($item['variant']), $search) !== false
    );
    return $matchesCat && $matchesSearch;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory List - Namtashae StockTrack</title>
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
        <a href="inventory.php" class="active">Inventory List</a>
        <a href="add_item.php">Add Product</a>
        <a href="transactions.php">Stock-In / Out</a>
        <a href="reports.php">Owner Report</a>
        <a href="login.php?logout=1" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <h1>Master Inventory List</h1>
        <p>Search real-time availability by product name, code, category, or size</p>
    </div>

    <div class="panel">
        <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px;">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Search code, item name, or size..." style="max-width: 300px;">
            <select name="cat" style="max-width: 180px;">
                <option value="All">All Categories</option>
                <option value="Footwear" <?= $catFilter === 'Footwear' ? 'selected' : '' ?>>Footwear</option>
                <option value="Clothing" <?= $catFilter === 'Clothing' ? 'selected' : '' ?>>Clothing</option>
                <option value="Textiles" <?= $catFilter === 'Textiles' ? 'selected' : '' ?>>Textiles</option>
                <option value="Leather Goods" <?= $catFilter === 'Leather Goods' ? 'selected' : '' ?>>Leather Goods</option>
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="inventory.php" class="btn" style="background:#64748b;">Reset</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Size / Variant</th>
                    <th>Unit Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filtered as $item): 
                    [$label, $badge] = getStockStatus($item['stock'], $item['reorder']);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['code']) ?></strong></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= htmlspecialchars($item['variant']) ?></td>
                    <td>&#8369;<?= number_format($item['price'], 2) ?></td>
                    <td><strong><?= $item['stock'] ?></strong></td>
                    <td><span class="badge <?= $badge ?>"><?= $label ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="owner-note">
            <strong>How this screen helps the owner:</strong> Allows the owner and staff to verify exact stock and size availability in seconds when assisting customers, preventing backroom search delays and missed sales.
        </div>
    </div>
</div>
</body>
</html>