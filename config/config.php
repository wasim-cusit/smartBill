<?php
// Main configuration file
// Developer: Engr. MUHAMMAD WASIM
// Contact: +92 334 2372772, muhammadwasim.cusit@gmail.com

// Include error handler
require_once __DIR__ . '/../error_handler.php';

session_start();

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Use custom error handler instead

// Include database connection
require_once 'database.php';

// Application settings
define('APP_NAME', 'SmartBill POS');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/smartbill/');

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour

// File upload settings
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// QR Code settings
define('QR_CODE_SIZE', 200);
define('QR_CODE_MARGIN', 10);

// Theme settings
define('THEMES', [
    'blue' => ['primary' => '#007bff', 'secondary' => '#6c757d'],
    'green' => ['primary' => '#28a745', 'secondary' => '#6c757d'],
    'red' => ['primary' => '#dc3545', 'secondary' => '#6c757d'],
    'purple' => ['primary' => '#6f42c1', 'secondary' => '#6c757d'],
    'classic' => ['primary' => '#343a40', 'secondary' => '#6c757d']
]);

// Helper functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function hasPermission($permission) {
    if (!isLoggedIn()) return false;
    
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        SELECT rp.permission 
        FROM role_permissions rp 
        JOIN users u ON u.role_id = rp.role_id 
        WHERE u.id = ? AND rp.permission = ?
    ");
    $stmt->execute([$_SESSION['user_id'], $permission]);
    
    return $stmt->rowCount() > 0;
}

function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

function generateInvoiceNumber() {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM invoices WHERE DATE(created_at) = CURDATE()");
    $stmt->execute();
    $result = $stmt->fetch();
    
    $count = $result['count'] + 1;
    return 'INV-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
}

function getSetting($key, $default = '') {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    
    return $result ? $result['setting_value'] : $default;
}

function addNotification($user_id, $title, $message, $type = 'info') {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        INSERT INTO notifications (user_id, title, message, type) 
        VALUES (?, ?, ?, ?)
    ");
    return $stmt->execute([$user_id, $title, $message, $type]);
}

function getNotifications($user_id, $limit = 10) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        SELECT * FROM notifications 
        WHERE user_id = ? 
        ORDER BY created_at DESC 
        LIMIT " . intval($limit)
    );
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getUnreadNotificationCount($user_id) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        SELECT COUNT(*) as count FROM notifications 
        WHERE user_id = ? AND is_read = 0
    ");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    return $result['count'];
}
?>
