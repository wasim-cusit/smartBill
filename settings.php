<?php
$page_title = 'Settings';
require_once 'includes/header.php';

if (!hasPermission('settings')) {
    echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
    require_once 'includes/footer.php';
    exit;
}

$db = new Database();
$conn = $db->getConnection();

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action']) && $_POST['action'] == 'update_settings') {
        $settings = [
            'company_name' => sanitize($_POST['company_name']),
            'company_address' => sanitize($_POST['company_address']),
            'company_phone' => sanitize($_POST['company_phone']),
            'company_email' => sanitize($_POST['company_email']),
            'tax_rate' => floatval($_POST['tax_rate']),
            'currency' => sanitize($_POST['currency']),
            'invoice_prefix' => sanitize($_POST['invoice_prefix']),
            'low_stock_threshold' => intval($_POST['low_stock_threshold'])
        ];
        
        $success = true;
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("
                INSERT INTO settings (setting_key, setting_value) 
                VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");
            if (!$stmt->execute([$key, $value])) {
                $success = false;
                break;
            }
        }
        
        if ($success) {
            addNotification($_SESSION['user_id'], 'Settings Updated', 'System settings have been updated successfully', 'success');
            echo '<div class="alert alert-success">Settings updated successfully!</div>';
        } else {
            echo '<div class="alert alert-danger">Failed to update settings!</div>';
        }
    }
}

// Get current settings
$stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings");
$stmt->execute();
$settings_data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Get system statistics
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM products");
$stmt->execute();
$total_products = $stmt->fetch()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM customers");
$stmt->execute();
$total_customers = $stmt->fetch()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM invoices");
$stmt->execute();
$total_invoices = $stmt->fetch()['count'];

$stmt = $conn->prepare("SELECT SUM(total) as total FROM invoices");
$stmt->execute();
$total_revenue = $stmt->fetch()['total'] ?: 0;
?>

<div class="row">
    <!-- System Information -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">System Information</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="h4 text-primary"><?php echo $total_products; ?></div>
                        <div class="text-muted">Products</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-success"><?php echo $total_customers; ?></div>
                        <div class="text-muted">Customers</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-info"><?php echo $total_invoices; ?></div>
                        <div class="text-muted">Invoices</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-warning"><?php echo formatCurrency($total_revenue); ?></div>
                        <div class="text-muted">Total Revenue</div>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-2">
                    <strong>App Version:</strong> <?php echo APP_VERSION; ?>
                </div>
                <div class="mb-2">
                    <strong>PHP Version:</strong> <?php echo PHP_VERSION; ?>
                </div>
                <div class="mb-2">
                    <strong>Database:</strong> MySQL
                </div>
                <div class="mb-2">
                    <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">System Settings</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_settings">
                    
                    <!-- Company Information -->
                    <h6 class="mb-3">Company Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" 
                                   value="<?php echo htmlspecialchars($settings_data['company_name'] ?? 'SmartBill POS'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="company_phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="company_phone" name="company_phone" 
                                   value="<?php echo htmlspecialchars($settings_data['company_phone'] ?? '+1-234-567-8900'); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="company_address" class="form-label">Address</label>
                        <textarea class="form-control" id="company_address" name="company_address" rows="2"><?php echo htmlspecialchars($settings_data['company_address'] ?? '123 Business St, City'); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="company_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="company_email" name="company_email" 
                               value="<?php echo htmlspecialchars($settings_data['company_email'] ?? 'info@smartbill.com'); ?>">
                    </div>
                    
                    <!-- Business Settings -->
                    <h6 class="mb-3">Business Settings</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                            <input type="number" step="0.01" class="form-control" id="tax_rate" name="tax_rate" 
                                   value="<?php echo $settings_data['tax_rate'] ?? '10'; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="currency" class="form-label">Currency</label>
                            <select class="form-select" id="currency" name="currency">
                                <option value="USD" <?php echo ($settings_data['currency'] ?? 'USD') == 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                                <option value="EUR" <?php echo ($settings_data['currency'] ?? '') == 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                                <option value="GBP" <?php echo ($settings_data['currency'] ?? '') == 'GBP' ? 'selected' : ''; ?>>GBP (£)</option>
                                <option value="INR" <?php echo ($settings_data['currency'] ?? '') == 'INR' ? 'selected' : ''; ?>>INR (₹)</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="invoice_prefix" class="form-label">Invoice Prefix</label>
                            <input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix" 
                                   value="<?php echo htmlspecialchars($settings_data['invoice_prefix'] ?? 'INV-'); ?>">
                        </div>
                    </div>
                    
                    <!-- Inventory Settings -->
                    <h6 class="mb-3">Inventory Settings</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="low_stock_threshold" class="form-label">Low Stock Threshold</label>
                            <input type="number" class="form-control" id="low_stock_threshold" name="low_stock_threshold" 
                                   value="<?php echo $settings_data['low_stock_threshold'] ?? '5'; ?>">
                            <small class="text-muted">Default minimum stock level for new products</small>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Database Management -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Database Management</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Backup Database</h6>
                        <p class="text-muted">Create a backup of your database</p>
                        <button class="btn btn-success" onclick="backupDatabase()">
                            <i class="fas fa-download me-2"></i>Create Backup
                        </button>
                    </div>
                    <div class="col-md-6">
                        <h6>System Maintenance</h6>
                        <p class="text-muted">Clean up old data and optimize system</p>
                        <button class="btn btn-warning" onclick="maintainSystem()">
                            <i class="fas fa-tools me-2"></i>Run Maintenance
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script>
function backupDatabase() {
    showLoading();
    
    fetch("ajax/backup_database.php", {
        method: "POST"
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showSuccess("Database backup created successfully!");
            // Download the backup file
            const link = document.createElement("a");
            link.href = data.file_path;
            link.download = data.filename;
            link.click();
        } else {
            showError(data.message || "Failed to create backup");
        }
    })
    .catch(error => {
        hideLoading();
        showError("Error creating backup");
    });
}

function maintainSystem() {
    confirmAction("This will clean up old data and optimize the system. Continue?", function() {
        showLoading();
        
        fetch("ajax/maintain_system.php", {
            method: "POST"
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showSuccess("System maintenance completed successfully!");
            } else {
                showError(data.message || "Maintenance failed");
            }
        })
        .catch(error => {
            hideLoading();
            showError("Error running maintenance");
        });
    });
}
</script>';

require_once 'includes/footer.php';
?>
