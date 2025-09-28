<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $customer_id = intval($_GET['id']);
    
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get customer info
    $stmt = $conn->prepare("
        SELECT c.*, 
               COUNT(i.id) as total_invoices,
               COALESCE(SUM(i.total), 0) as total_spent
        FROM customers c
        LEFT JOIN invoices i ON c.id = i.customer_id
        WHERE c.id = ?
        GROUP BY c.id
    ");
    $stmt->execute([$customer_id]);
    $customer = $stmt->fetch();
    
    if ($customer) {
        // Get customer invoices
        $stmt = $conn->prepare("
            SELECT * FROM invoices 
            WHERE customer_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$customer_id]);
        $invoices = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true, 
            'customer' => $customer,
            'invoices' => $invoices
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Customer not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
