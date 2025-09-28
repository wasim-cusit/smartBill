<?php
// Simple database connection test
// Developer: Engr. MUHAMMAD WASIM
// Contact: +92 334 2372772, muhammadwasim.cusit@gmail.com

try {
    require_once 'config/database.php';
    
    echo "<h2>Database Connection Test</h2>";
    echo "<p>Testing database connection...</p>";
    
    $db = new Database();
    $conn = $db->getConnection();
    
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Test users table
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
    $stmt->execute();
    $user_count = $stmt->fetch();
    echo "<p>Users in database: " . $user_count['count'] . "</p>";
    
    // Test roles table
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM roles");
    $stmt->execute();
    $role_count = $stmt->fetch();
    echo "<p>Roles in database: " . $role_count['count'] . "</p>";
    
    // Test role_permissions table
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM role_permissions");
    $stmt->execute();
    $permission_count = $stmt->fetch();
    echo "<p>Role permissions in database: " . $permission_count['count'] . "</p>";
    
    // Test specific user query
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p style='color: green;'>✅ Current user found: " . htmlspecialchars($user['full_name']) . "</p>";
        } else {
            echo "<p style='color: red;'>❌ Current user not found</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ No user session found</p>";
    }
    
    echo "<p><a href='profile.php'>Go to Profile Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='error.php?code=500&message=" . urlencode($e->getMessage()) . "'>View Error Page</a></p>";
}
?>
