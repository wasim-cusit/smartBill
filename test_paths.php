<?php
// Test script to verify all file paths are working correctly
echo "<h2>SmartBill POS - Path Testing</h2>";

// Test 1: Check if config files exist
echo "<h3>1. Config Files</h3>";
$config_files = [
    'config/config.php',
    'config/database.php'
];

foreach ($config_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

// Test 2: Test config loading
echo "<h3>2. Config Loading</h3>";
try {
    require_once 'config/config.php';
    echo "✅ config.php loaded successfully<br>";
    
    if (class_exists('Database')) {
        echo "✅ Database class available<br>";
    } else {
        echo "❌ Database class not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error loading config: " . $e->getMessage() . "<br>";
}

// Test 3: Test includes
echo "<h3>3. Include Files</h3>";
$include_files = [
    'includes/header.php',
    'includes/footer.php'
];

foreach ($include_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

// Test 4: Test main pages
echo "<h3>4. Main Pages</h3>";
$main_pages = [
    'dashboard.php',
    'products.php',
    'invoice.php',
    'customers.php',
    'reports.php',
    'users.php',
    'settings.php'
];

foreach ($main_pages as $page) {
    if (file_exists($page)) {
        echo "✅ $page exists<br>";
    } else {
        echo "❌ $page missing<br>";
    }
}

// Test 5: Test AJAX files
echo "<h3>5. AJAX Files</h3>";
$ajax_files = [
    'ajax/change_theme.php',
    'ajax/toggle_dark_mode.php',
    'ajax/get_product.php',
    'ajax/get_customer_history.php',
    'ajax/check_stock_alerts.php',
    'ajax/backup_database.php',
    'ajax/maintain_system.php'
];

foreach ($ajax_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

// Test 6: Test auth files
echo "<h3>6. Auth Files</h3>";
$auth_files = [
    'auth/login.php',
    'auth/logout.php'
];

foreach ($auth_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

echo "<h3>7. Path Resolution Test</h3>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Config path test: " . (file_exists(__DIR__ . '/config/config.php') ? '✅' : '❌') . "<br>";
echo "Includes path test: " . (file_exists(__DIR__ . '/includes/header.php') ? '✅' : '❌') . "<br>";

echo "<h3>8. Quick Access Links</h3>";
echo "<a href='install.php' class='btn btn-primary'>Run Installation</a> ";
echo "<a href='test_install.php' class='btn btn-info'>Test Installation</a> ";
echo "<a href='auth/login.php' class='btn btn-success'>Login</a>";
?>
