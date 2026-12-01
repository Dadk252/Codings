<?php
require_once 'config.php';
requireLogin();

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $type = $_POST['type'] ?? 'Stock-Out (Sold)';
    $qty  = (int)($_POST['qty'] ?? 0);

    foreach ($_SESSION['inventory'] as &$item) {
        if ($item['code'] === $code) {
            if (strpos($type, 'Stock-Out') !== false && $qty > $item['stock']) {
                $err = "Cannot deduct {$qty} units—only {$item['stock']} available for {$item['name']}.";
            } else {
                if (strpos($type, 'Stock-In') !== false) {
                    $item['stock'] += $qty;
                    $amount = 0;
                } else {
                    $item['stock'] -= $qty;
                    $amount = $qty * $item['price'];
                }

                array_unshift($_SESSION['transactions'], [
                    'date'   => date('Y-m-d h:i A'),
                    'code'   => $item['code'],
                    'name'   => "{$item['name']} ({$item['variant']})",
                    'type'   => $type,
                    'qty'    => $qty,
                    'amount' => $amount,
                    'by'     => $_SESSION['user']['role']
                ]);
                $msg = "Recorded {$type}: {$qty} unit(s) of {$item['name']}. Remaining stock: {$item['stock']}.";
            }
            break;
        }
    }
    unset($item);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stock-In / Stock-Out - Namtashae StockTrack</title>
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
        <a href="transactions.php" class="active">Stock-In / Out</a>
        <a href="reports.php">Owner Report</a>
        <a href="login.php?logout=1" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <h1>Record Stock Movement (Stock-In / Stock-Out)</h1>
        <p>Automatically update inventory balances whenever items are sold or delivered</p>
    </div>

    <div class="panel">
        <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Select Product</label>
                    <select name="code" required>
                        <?php foreach ($_SESSION['inventory'] as $item): ?>
                            <option value="<?= htmlspecialchars($item['code']) ?>">
                                <?= htmlspecialchars($item['code'] . ' - ' . $item['name'] . ' (' . $item['variant'] . ') [Stock: ' . $item['stock'] . ']') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Movement Type</label>
                    <select name="type" required>
                        <option value="Stock-Out (Sold)">Stock-Out (Sold)</option>
                        <option value="Stock-In (Delivery)">Stock-In (Supplier Delivery)</option>
                        <option value="Stock-Out (Damaged)">Stock-Out (Damaged / Return)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="qty" min="1" value="1" required>
                </div>
            </div>
            <button type="submit" class="btn">Record Movement</button>
        </form>
    </div>

    <div class="panel">
        <h2>Recent Stock Movement Log</h2>
        <table>
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>Item</th>
                    <th>Type</th>
                    <th>Qty</th>
                    <th>Sales Value</th>
                    <th>Recorded By</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['transactions'] as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['date']) ?></td>
                    <td><?= htmlspecialchars($t['name']) ?></td>
                    <td><?= htmlspecialchars($t['type']) ?></td>
                    <td><strong><?= $t['qty'] ?></strong></td>
                    <td><?= $t['amount'] > 0 ? '&#8369;' . number_format($t['amount'], 2) : '-' ?></td>
                    <td><?= htmlspecialchars($t['by']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="owner-note">
            <strong>How this screen helps the owner:</strong> Eliminates manual tallying errors by automatically adding new deliveries or deducting sold items in real time while keeping an audit trail of who logged each change.
        </div>
    </div>
</div>
</body>
</html>