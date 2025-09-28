<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Delete all notifications for the current user
    $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
    $result = $stmt->execute([$_SESSION['user_id']]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'All notifications cleared']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to clear notifications']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
