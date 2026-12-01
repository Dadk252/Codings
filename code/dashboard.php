<?php
require_once 'config.php';
requireLogin();

$inventory = $_SESSION['inventory'];
$transactions = $_SESSION['transactions'];

$totalSkus = count($inventory);
$totalUnits = 0;
$lowStockItems = [];
$todaySales = 0;

foreach ($inventory as $item) {
    $totalUnits += $item['stock'];
    if ($item['stock'] <= $item['reorder']) {
        $lowStockItems[] = $item;
    }
}

foreach ($transactions as $t) {
    if (strpos($t['type'], 'Stock-Out') !== false) {
        $todaySales += $t['amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Namtashae StockTrack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div class="brand">
        Namtashae StockTrack
        <span>Shoes &amp; Apparel Inventory System &bull; Logged in as: <?= htmlspecialchars($_SESSION['user']['role']) ?></span>
    </div>
    <div class="nav-links">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="inventory.php">Inventory List</a>
        <a href="add_item.php">Add Product</a>
        <a href="transactions.php">Stock-In / Out</a>
        <a href="reports.php">Owner Report</a>
        <a href="login.php?logout=1" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <h1>Store Inventory Dashboard</h1>
        <p>Real-time stock overview for Namtashae Shoes &amp; Apparel Center</p>
    </div>

    <div class="cards-grid">
        <div class="card">
            <h3>Product Variants</h3>
            <div class="value"><?= $totalSkus ?></div>
        </div>
        <div class="card success">
            <h3>Total Units on Hand</h3>
            <div class="value"><?= $totalUnits ?></div>
        </div>
        <div class="card warning">
            <h3>Low-Stock Alerts</h3>
            <div class="value"><?= count($lowStockItems) ?></div>
        </div>
        <div class="card dark">
            <h3>Today's Recorded Sales</h3>
            <div class="value">&#8369;<?= number_format($todaySales, 2) ?></div>
        </div>
    </div>

    <div class="panel">
        <h2>Priority Low-Stock Warnings (Needs Reorder)</h2>
        <?php if (empty($lowStockItems)): ?>
            <p>All items are currently above their reorder levels.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Size / Variant</th>
                        <th>Remaining</th>
                        <th>Reorder Level</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStockItems as $item): 
                        [$label, $badge] = getStockStatus($item['stock'], $item['reorder']);
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($item['code']) ?></strong></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['category']) ?></td>
                        <td><?= htmlspecialchars($item['variant']) ?></td>
                        <td><strong><?= $item['stock'] ?></strong></td>
                        <td><?= $item['reorder'] ?></td>
                        <td><span class="badge <?= $badge ?>"><?= $label ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="owner-note">
            <strong>How this screen helps the owner:</strong> Instead of manually checking shelves or flipping through paper notebooks, the owner immediately sees which shoe sizes, apparel, or textiles are running low and today's sales total upon opening the system.
        </div>
    </div>
</div>
</body>
</html>