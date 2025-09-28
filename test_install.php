<?php
// Test script to verify SmartBill POS installation
echo "<h2>SmartBill POS Installation Test</h2>";

// Test 1: Check PHP version
echo "<h3>1. PHP Version Check</h3>";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✅ PHP Version: " . PHP_VERSION . " (OK)<br>";
} else {
    echo "❌ PHP Version: " . PHP_VERSION . " (Requires 7.4+)<br>";
}

// Test 2: Check required extensions
echo "<h3>2. Required Extensions</h3>";
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'session', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext extension loaded<br>";
    } else {
        echo "❌ $ext extension missing<br>";
    }
}

// Test 3: Check file permissions
echo "<h3>3. File Permissions</h3>";
$directories = ['config', 'uploads', 'backups', 'temp'];
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        if (is_writable($dir)) {
            echo "✅ $dir directory is writable<br>";
        } else {
            echo "❌ $dir directory is not writable<br>";
        }
    } else {
        echo "⚠️ $dir directory does not exist<br>";
    }
}

// Test 4: Check database connection
echo "<h3>4. Database Connection</h3>";
if (file_exists('config/database.php')) {
    try {
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();
        if ($conn) {
            echo "✅ Database connection successful<br>";
            
            // Test tables
            $tables = ['users', 'roles', 'products', 'customers', 'invoices', 'invoice_items', 'notifications', 'settings'];
            foreach ($tables as $table) {
                $stmt = $conn->prepare("SHOW TABLES LIKE ?");
                $stmt->execute([$table]);
                if ($stmt->rowCount() > 0) {
                    echo "✅ Table '$table' exists<br>";
                } else {
                    echo "❌ Table '$table' missing<br>";
                }
            }
        } else {
            echo "❌ Database connection failed<br>";
        }
    } catch (Exception $e) {
        echo "❌ Database error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ Database configuration file not found<br>";
}

// Test 5: Check sample data
echo "<h3>5. Sample Data</h3>";
if (file_exists('config/database.php')) {
    try {
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();
        
        if ($conn) {
            // Check users
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
            $stmt->execute();
            $user_count = $stmt->fetch()['count'];
            echo "Users: $user_count<br>";
            
            // Check products
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products");
            $stmt->execute();
            $product_count = $stmt->fetch()['count'];
            echo "Products: $product_count<br>";
            
            // Check customers
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM customers");
            $stmt->execute();
            $customer_count = $stmt->fetch()['count'];
            echo "Customers: $customer_count<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error checking sample data: " . $e->getMessage() . "<br>";
    }
}

echo "<h3>6. Installation Status</h3>";
if (file_exists('config/database.php')) {
    echo "✅ Installation appears to be complete<br>";
    echo "<a href='auth/login.php' class='btn btn-primary'>Go to Login</a>";
} else {
    echo "❌ Installation not complete<br>";
    echo "<a href='install.php' class='btn btn-warning'>Run Installation</a>";
}
?>
