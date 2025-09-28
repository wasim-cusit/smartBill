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
    
    // Create backup directory if it doesn't exist
    $backup_dir = '../backups/';
    if (!file_exists($backup_dir)) {
        mkdir($backup_dir, 0755, true);
    }
    
    // Generate backup filename
    $filename = 'smartbill_backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backup_dir . $filename;
    
    // Get database configuration
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'smartbill';
    
    // Create mysqldump command
    $command = "mysqldump -h $host -u $username" . ($password ? " -p$password" : "") . " $database > $filepath";
    
    // Execute backup
    exec($command, $output, $return_var);
    
    if ($return_var === 0 && file_exists($filepath)) {
        echo json_encode([
            'success' => true,
            'filename' => $filename,
            'file_path' => 'backups/' . $filename,
            'size' => filesize($filepath)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create backup']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
