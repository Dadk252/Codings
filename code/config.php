<?php
session_start();

// Initialize sample retail inventory for Namtashae Shoes & Apparel Center
if (!isset($_SESSION['inventory'])) {
    $_SESSION['inventory'] = [
        [
            'code' => 'FW-001',
            'name' => 'Classic Leather Loafers',
            'category' => 'Footwear',
            'variant' => 'Black / Size 41',
            'price' => 1450.00,
            'stock' => 3,
            'reorder' => 5
        ],
        [
            'code' => 'FW-002',
            'name' => 'Canvas Everyday Sneakers',
            'category' => 'Footwear',
            'variant' => 'White / Size 39',
            'price' => 890.00,
            'stock' => 14,
            'reorder' => 5
        ],
        [
            'code' => 'CL-001',
            'name' => 'Cotton Polo Shirt',
            'category' => 'Clothing',
            'variant' => 'Navy Blue / Large',
            'price' => 450.00,
            'stock' => 2,
            'reorder' => 6
        ],
        [
            'code' => 'CL-002',
            'name' => 'Denim Straight Jeans',
            'category' => 'Clothing',
            'variant' => 'Dark Wash / Size 32',
            'price' => 950.00,
            'stock' => 9,
            'reorder' => 4
        ],
        [
            'code' => 'TX-001',
            'name' => 'Woven Cotton Fabric Roll',
            'category' => 'Textiles',
            'variant' => 'Cream / Per Yard',
            'price' => 180.00,
            'stock' => 4,
            'reorder' => 10
        ],
        [
            'code' => 'LG-001',
            'name' => 'Genuine Leather Belt',
            'category' => 'Leather Goods',
            'variant' => 'Brown / 36 in',
            'price' => 550.00,
            'stock' => 8,
            'reorder' => 4
        ]
    ];
}

// Initialize sample stock movement logs
if (!isset($_SESSION['transactions'])) {
    $_SESSION['transactions'] = [
        [
            'date' => '2026-11-26 09:30 AM',
            'code' => 'FW-001',
            'name' => 'Classic Leather Loafers (Black / Size 41)',
            'type' => 'Stock-Out (Sold)',
            'qty' => 2,
            'amount' => 2900.00,
            'by' => 'Staff'
        ],
        [
            'date' => '2026-11-26 11:15 AM',
            'code' => 'CL-001',
            'name' => 'Cotton Polo Shirt (Navy Blue / Large)',
            'type' => 'Stock-Out (Sold)',
            'qty' => 3,
            'amount' => 1350.00,
            'by' => 'Staff'
        ],
        [
            'date' => '2026-11-26 02:00 PM',
            'code' => 'FW-002',
            'name' => 'Canvas Everyday Sneakers (White / Size 39)',
            'type' => 'Stock-In (Delivery)',
            'qty' => 10,
            'amount' => 0.00,
            'by' => 'Owner'
        ]
    ];
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

function getStockStatus($stock, $reorder) {
    if ($stock <= 0) {
        return ['Out of Stock', 'badge-danger'];
    } elseif ($stock <= $reorder) {
        return ['Low Stock', 'badge-warning'];
    }
    return ['In Stock', 'badge-success'];
}
?>