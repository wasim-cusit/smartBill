<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

$db = new Database();
$conn = $db->getConnection();

// Toggle dark mode
$new_dark_mode = !($_SESSION['dark_mode'] ?? false);

$stmt = $conn->prepare("UPDATE users SET dark_mode = ? WHERE id = ?");
if ($stmt->execute([$new_dark_mode ? 1 : 0, $_SESSION['user_id']])) {
    $_SESSION['dark_mode'] = $new_dark_mode;
    echo json_encode(['success' => true, 'dark_mode' => $new_dark_mode]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update dark mode']);
}
?>
