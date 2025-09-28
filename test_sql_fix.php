<?php
// Test script to verify SQL fix
echo "<h2>SmartBill POS - SQL Fix Test</h2>";

try {
    require_once 'config/config.php';
    echo "✅ Config loaded successfully<br>";
    
    // Test database connection
    $db = new Database();
    $conn = $db->getConnection();
    
    if ($conn) {
        echo "✅ Database connection successful<br>";
        
        // Test the getNotifications function
        try {
            $notifications = getNotifications(1, 5);
            echo "✅ getNotifications function works (returned " . count($notifications) . " notifications)<br>";
        } catch (Exception $e) {
            echo "❌ getNotifications function error: " . $e->getMessage() . "<br>";
        }
        
        // Test the getUnreadNotificationCount function
        try {
            $count = getUnreadNotificationCount(1);
            echo "✅ getUnreadNotificationCount function works (count: $count)<br>";
        } catch (Exception $e) {
            echo "❌ getUnreadNotificationCount function error: " . $e->getMessage() . "<br>";
        }
        
    } else {
        echo "❌ Database connection failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<h3>Test Complete</h3>";
echo "<a href='dashboard.php' class='btn btn-primary'>Test Dashboard</a> ";
echo "<a href='auth/login.php' class='btn btn-success'>Go to Login</a>";
?>
