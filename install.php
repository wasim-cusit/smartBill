<?php
// SmartBill POS Installation Script
session_start();

// Check if already installed
if (file_exists('config/database.php') && !isset($_GET['reinstall'])) {
    $step = 6; // Show already installed message
} else {
    $step = isset($_GET['step']) ? intval($_GET['step']) : 1;
}

$error = '';
$success = '';

// Handle form submissions
if ($_POST) {
    switch ($step) {
        case 2:
            // Database connection test
            $host = $_POST['db_host'];
            $username = $_POST['db_username'];
            $password = $_POST['db_password'];
            $database = $_POST['db_name'];
            
            try {
                $pdo = new PDO("mysql:host=$host", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Create database if it doesn't exist
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database`");
                
                $_SESSION['db_config'] = compact('host', 'username', 'password', 'database');
                $success = 'Database connection successful!';
                header('Location: install.php?step=3');
                exit;
            } catch (PDOException $e) {
                $error = 'Database connection failed: ' . $e->getMessage();
            }
            break;
            
        case 3:
            // Create database tables
            $config = $_SESSION['db_config'];
            try {
                $pdo = new PDO("mysql:host={$config['host']};dbname={$config['database']}", 
                              $config['username'], $config['password']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Read and execute SQL file
                $sql = file_get_contents('database/smartbill.sql');
                if ($sql === false) {
                    throw new Exception('Could not read SQL file');
                }
                
                // Split SQL into individual statements
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        $pdo->exec($statement);
                    }
                }
                
                $success = 'Database tables created successfully!';
                header('Location: install.php?step=4');
                exit;
            } catch (Exception $e) {
                $error = 'Database setup failed: ' . $e->getMessage();
            }
            break;
            
        case 4:
            // Create admin user
            $config = $_SESSION['db_config'];
            try {
                $pdo = new PDO("mysql:host={$config['host']};dbname={$config['database']}", 
                              $config['username'], $config['password']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $admin_username = $_POST['admin_username'];
                $admin_email = $_POST['admin_email'];
                $admin_password = password_hash($_POST['admin_password'], PASSWORD_DEFAULT);
                $admin_name = $_POST['admin_name'];
                
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ?, full_name = ? WHERE id = 1");
                $stmt->execute([$admin_username, $admin_email, $admin_password, $admin_name]);
                
                // Update database configuration
                $config_content = "<?php
// Database configuration
class Database {
    private \$host = '{$config['host']}';
    private \$db_name = '{$config['database']}';
    private \$username = '{$config['username']}';
    private \$password = '{$config['password']}';
    private \$conn;

    public function getConnection() {
        \$this->conn = null;
        
        try {
            \$this->conn = new PDO(
                \"mysql:host=\" . \$this->host . \";dbname=\" . \$this->db_name,
                \$this->username,
                \$this->password
            );
            \$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException \$exception) {
            echo \"Connection error: \" . \$exception->getMessage();
        }
        
        return \$this->conn;
    }
}
?>";
                
                if (!file_put_contents('config/database.php', $config_content)) {
                    throw new Exception('Could not write database configuration file');
                }
                
                // Create necessary directories
                $directories = ['uploads', 'backups', 'temp'];
                foreach ($directories as $dir) {
                    if (!file_exists($dir)) {
                        if (!mkdir($dir, 0755, true)) {
                            throw new Exception("Could not create directory: $dir");
                        }
                    }
                }
                
                $success = 'Installation completed successfully!';
                header('Location: install.php?step=5');
                exit;
            } catch (Exception $e) {
                $error = 'Admin user creation failed: ' . $e->getMessage();
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartBill POS - Installation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .install-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
        }
        .step.active {
            background: #007bff;
            color: white;
        }
        .step.completed {
            background: #28a745;
            color: white;
        }
        .step.pending {
            background: #e9ecef;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="install-card">
                    <div class="card-header text-center py-4">
                        <i class="fas fa-cash-register fa-3x text-primary mb-3"></i>
                        <h2 class="mb-0">SmartBill POS Installation</h2>
                        <p class="text-muted">Complete POS system setup</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <!-- Step Indicator -->
                        <?php if ($step < 6): ?>
                        <div class="step-indicator">
                            <div class="step <?php echo $step >= 1 ? ($step == 1 ? 'active' : 'completed') : 'pending'; ?>">1</div>
                            <div class="step <?php echo $step >= 2 ? ($step == 2 ? 'active' : 'completed') : 'pending'; ?>">2</div>
                            <div class="step <?php echo $step >= 3 ? ($step == 3 ? 'active' : 'completed') : 'pending'; ?>">3</div>
                            <div class="step <?php echo $step >= 4 ? ($step == 4 ? 'active' : 'completed') : 'pending'; ?>">4</div>
                            <div class="step <?php echo $step >= 5 ? ($step == 5 ? 'active' : 'completed') : 'pending'; ?>">5</div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php switch ($step): case 1: ?>
                            <h4>Welcome to SmartBill POS</h4>
                            <p>This installation wizard will help you set up your POS system. Please ensure you have:</p>
                            <ul>
                                <li>PHP 7.4 or higher</li>
                                <li>MySQL 5.7 or higher</li>
                                <li>Web server (Apache/Nginx)</li>
                                <li>Database credentials</li>
                            </ul>
                            <div class="text-center">
                                <a href="install.php?step=2" class="btn btn-primary btn-lg">
                                    <i class="fas fa-arrow-right me-2"></i>Start Installation
                                </a>
                            </div>
                        <?php break; case 2: ?>
                            <h4>Database Configuration</h4>
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="db_host" class="form-label">Database Host</label>
                                        <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="db_name" class="form-label">Database Name</label>
                                        <input type="text" class="form-control" id="db_name" name="db_name" value="smartbill" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="db_username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="db_username" name="db_username" value="root" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="db_password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="db_password" name="db_password">
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-database me-2"></i>Test Connection
                                    </button>
                                </div>
                            </form>
                        <?php break; case 3: ?>
                            <h4>Database Setup</h4>
                            <p>Creating database tables and inserting sample data...</p>
                            <form method="POST">
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-cogs me-2"></i>Setup Database
                                    </button>
                                </div>
                            </form>
                        <?php break; case 4: ?>
                            <h4>Admin Account</h4>
                            <p>Create your administrator account:</p>
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="admin_username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="admin_username" name="admin_username" value="admin" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="admin_email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="admin_email" name="admin_email" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="admin_name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="admin_name" name="admin_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="admin_password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="admin_password" name="admin_password" required>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-user-shield me-2"></i>Create Admin
                                    </button>
                                </div>
                            </form>
                        <?php break; case 5: ?>
                            <div class="text-center">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h4>Installation Complete!</h4>
                                <p>Your SmartBill POS system has been successfully installed.</p>
                                <div class="alert alert-info">
                                    <strong>Default Login Credentials:</strong><br>
                                    Username: admin<br>
                                    Password: [Your chosen password]
                                </div>
                                <a href="auth/login.php" class="btn btn-success btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login to System
                                </a>
                            </div>
                        <?php break; case 6: ?>
                            <div class="text-center">
                                <i class="fas fa-info-circle fa-4x text-info mb-3"></i>
                                <h4>Already Installed</h4>
                                <p>SmartBill POS system is already installed on this server.</p>
                                <div class="alert alert-warning">
                                    <strong>Note:</strong> If you want to reinstall, please delete the config/database.php file first.
                                </div>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="auth/login.php" class="btn btn-success">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to System
                                    </a>
                                    <a href="install.php?reinstall=1" class="btn btn-warning">
                                        <i class="fas fa-redo me-2"></i>Reinstall
                                    </a>
                                </div>
                            </div>
                        <?php break; endswitch; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
