<?php
require_once 'config.php';
requireLogin();

$categorySummary = [];
$totalInventoryValue = 0;
$reorderList = [];

foreach ($_SESSION['inventory'] as $item) {
    $cat = $item['category'];
    $val = $item['stock'] * $item['price'];
    $totalInventoryValue += $val;

    if (!isset($categorySummary[$cat])) {
        $categorySummary[$cat] = ['units' => 0, 'value' => 0];
    }
    $categorySummary[$cat]['units'] += $item['stock'];
    $categorySummary[$cat]['value'] += $val;

    if ($item['stock'] <= $item['reorder']) {
        $reorderList[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Report - Namtashae StockTrack</title>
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
        <a href="add_item.php">Add Product</a>
        <a href="transactions.php">Stock-In / Out</a>
        <a href="reports.php" class="active">Owner Report</a>
        <a href="login.php?logout=1" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
        <div>
            <h1>Owner Inventory &amp; Restock Summary Report</h1>
            <p>Generated on <?= date('F d, Y') ?> &bull; Namtashae Shoes &amp; Apparel Center</p>
        </div>
        <button onclick="window.print()" class="btn">Print / Save PDF Report</button>
    </div>

    <div class="panel">
        <h2>1. Inventory Valuation by Category</h2>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Units on Hand</th>
                    <th>Estimated Retail Stock Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorySummary as $cat => $data): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($cat) ?></strong></td>
                    <td><?= $data['units'] ?> units</td>
                    <td>&#8369;<?= number_format($data['value'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:#f8fafc; font-weight:bold;">
                    <td>TOTAL STORE INVENTORY</td>
                    <td><?= array_sum(array_column($categorySummary, 'units')) ?> units</td>
                    <td>&#8369;<?= number_format($totalInventoryValue, 2) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2>2. Recommended Supplier Restock List</h2>
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Product &amp; Variant</th>
                    <th>Current Stock</th>
                    <th>Reorder Level</th>
                    <th>Suggested Order Qty</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reorderList as $item): 
                    $suggested = max(5, ($item['reorder'] * 2) - $item['stock']);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['code']) ?></strong></td>
                    <td><?= htmlspecialchars($item['name'] . ' (' . $item['variant'] . ')') ?></td>
                    <td style="color:#b91c1c; font-weight:bold;"><?= $item['stock'] ?></td>
                    <td><?= $item['reorder'] ?></td>
                    <td><strong>+<?= $suggested ?> units</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="owner-note">
            <strong>How this screen helps the owner:</strong> Summarizes total capital tied up in stock by product category and generates a ready-to-print restock checklist so the owner makes accurate supplier orders without manual recounting.
        </div>
    </div>
</div>
</body>
</html>


