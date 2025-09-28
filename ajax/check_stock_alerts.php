<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

$db = new Database();
$conn = $db->getConnection();

// Check for low stock products
$stmt = $conn->prepare("
    SELECT * FROM products 
    WHERE stock <= min_stock AND stock > 0
    ORDER BY stock ASC
");
$stmt->execute();
$low_stock_products = $stmt->fetchAll();

// Check for out of stock products
$stmt = $conn->prepare("
    SELECT * FROM products 
    WHERE stock = 0
    ORDER BY name ASC
");
$stmt->execute();
$out_of_stock_products = $stmt->fetchAll();

$alerts = [];

// Add low stock alerts
foreach ($low_stock_products as $product) {
    $alerts[] = [
        'type' => 'warning',
        'title' => 'Low Stock Alert',
        'message' => "Product '{$product['name']}' is running low (Stock: {$product['stock']})",
        'product_id' => $product['id']
    ];
}

// Add out of stock alerts
foreach ($out_of_stock_products as $product) {
    $alerts[] = [
        'type' => 'danger',
        'title' => 'Out of Stock',
        'message' => "Product '{$product['name']}' is out of stock",
        'product_id' => $product['id']
    ];
}

// Add notifications to database
foreach ($alerts as $alert) {
    addNotification($_SESSION['user_id'], $alert['title'], $alert['message'], $alert['type']);
}

echo json_encode([
    'success' => true,
    'alerts' => $alerts,
    'count' => count($alerts)
]);
?>
