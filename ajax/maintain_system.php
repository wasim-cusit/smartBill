<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

if (!hasPermission('settings')) {
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $maintenance_log = [];
    
    // Clean up old notifications (older than 30 days)
    $stmt = $conn->prepare("DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
    $stmt->execute();
    $deleted_notifications = $stmt->rowCount();
    $maintenance_log[] = "Cleaned up $deleted_notifications old notifications";
    
    // Optimize tables
    $tables = ['users', 'products', 'customers', 'invoices', 'invoice_items', 'notifications', 'settings'];
    foreach ($tables as $table) {
        $stmt = $conn->prepare("OPTIMIZE TABLE $table");
        $stmt->execute();
    }
    $maintenance_log[] = "Optimized all database tables";
    
    // Update product statistics
    $stmt = $conn->prepare("
        UPDATE products p 
        SET updated_at = NOW() 
        WHERE p.id IN (
            SELECT DISTINCT ii.product_id 
            FROM invoice_items ii 
            JOIN invoices i ON ii.invoice_id = i.id 
            WHERE i.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        )
    ");
    $stmt->execute();
    $maintenance_log[] = "Updated product statistics";
    
    // Clean up temporary files (if any)
    $temp_dir = '../temp/';
    if (file_exists($temp_dir)) {
        $files = glob($temp_dir . '*');
        $deleted_files = 0;
        foreach ($files as $file) {
            if (is_file($file) && filemtime($file) < (time() - 3600)) { // Older than 1 hour
                unlink($file);
                $deleted_files++;
            }
        }
        if ($deleted_files > 0) {
            $maintenance_log[] = "Cleaned up $deleted_files temporary files";
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'System maintenance completed successfully',
        'log' => $maintenance_log
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
