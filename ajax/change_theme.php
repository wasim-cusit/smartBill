<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_POST && isset($_POST['theme'])) {
    $theme = sanitize($_POST['theme']);
    
    if (in_array($theme, array_keys(THEMES))) {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("UPDATE users SET theme_preference = ? WHERE id = ?");
        if ($stmt->execute([$theme, $_SESSION['user_id']])) {
            $_SESSION['theme'] = $theme;
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update theme']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid theme']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
