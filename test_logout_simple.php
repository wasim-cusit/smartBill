<?php
// Simple logout test
echo "<h2>Logout Test</h2>";

// Check if logout file exists
if (file_exists('auth/logout.php')) {
    echo "<p style='color: green;'>✅ Logout file exists: auth/logout.php</p>";
} else {
    echo "<p style='color: red;'>❌ Logout file not found</p>";
}

// Check if config file exists
if (file_exists('config/config.php')) {
    echo "<p style='color: green;'>✅ Config file exists: config/config.php</p>";
} else {
    echo "<p style='color: red;'>❌ Config file not found</p>";
}

// Check redirect function
if (function_exists('redirect')) {
    echo "<p style='color: green;'>✅ Redirect function exists</p>";
} else {
    echo "<p style='color: red;'>❌ Redirect function not found</p>";
}

echo "<h3>Test Logout Link</h3>";
echo "<p><a href='auth/logout.php' style='color: blue;'>Click here to test logout</a></p>";

echo "<h3>Current Session</h3>";
session_start();
if (isset($_SESSION['user_id'])) {
    echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
    echo "<p>Full Name: " . ($_SESSION['full_name'] ?? 'Not set') . "</p>";
} else {
    echo "<p>No active session</p>";
}
?>
