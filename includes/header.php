<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

// Get user notifications
$notifications = getNotifications($_SESSION['user_id'], 5);
$unread_count = getUnreadNotificationCount($_SESSION['user_id']);

// Get user permissions
$db = new Database();
$conn = $db->getConnection();
$stmt = $conn->prepare("
    SELECT rp.permission 
    FROM role_permissions rp 
    JOIN users u ON u.role_id = rp.role_id 
    WHERE u.id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$permissions = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get current theme
$current_theme = $_SESSION['theme'] ?? 'blue';
$dark_mode = $_SESSION['dark_mode'] ?? false;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?php echo $dark_mode ? 'dark' : 'light'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- QR Scanner -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.0/quagga.min.js"></script>
    
    <style>
        :root {
            --primary-color: <?php echo THEMES[$current_theme]['primary']; ?>;
            --secondary-color: <?php echo THEMES[$current_theme]['secondary']; ?>;
        }
        
        /* Professional Header Design */
        .top-header {
            background: #ffffff;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 24px;
            min-height: 60px;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        /* Professional Button Styles */
        .btn-header {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            position: relative;
        }
        
        .btn-header:hover {
            background: #e9ecef;
            border-color: #adb5bd;
            color: #495057;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn-header:active {
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .btn-header i {
            font-size: 16px;
        }
        
        /* Professional Notification System */
        .btn-notification {
            position: relative;
        }
        
        .notification-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Notification Popup */
        .notification-popup {
            position: fixed;
            top: 80px;
            right: 20px;
            width: 350px;
            max-height: 500px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            z-index: 1050;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        
        .notification-popup.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .notification-header {
            background: #f8f9fa;
            padding: 16px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .notification-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: #6c757d;
            font-size: 18px;
            cursor: pointer;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        
        .notification-close:hover {
            background: #e9ecef;
            color: #495057;
        }
        
        .notification-body {
            max-height: 400px;
            overflow-y: auto;
            padding: 0;
        }
        
        .notification-item {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f3f4;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        
        .notification-item:hover {
            background: #f8f9fa;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .notification-icon.success {
            background: #d4edda;
            color: #155724;
        }
        
        .notification-icon.warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .notification-icon.info {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .notification-icon.error {
            background: #f8d7da;
            color: #721c24;
        }
        
        .notification-content {
            flex: 1;
            min-width: 0;
        }
        
        .notification-content h6 {
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 4px 0;
            line-height: 1.3;
        }
        
        .notification-content p {
            font-size: 13px;
            color: #6c757d;
            margin: 0 0 6px 0;
            line-height: 1.4;
        }
        
        .notification-time {
            font-size: 12px;
            color: #adb5bd;
            margin: 0;
        }
        
        .notification-footer {
            padding: 12px 20px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            text-align: center;
        }
        
        .notification-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .notification-footer a:hover {
            text-decoration: underline;
        }
        
        .notification-empty {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .notification-empty i {
            font-size: 48px;
            color: #dee2e6;
            margin-bottom: 16px;
        }
        
        .notification-empty p {
            margin: 0;
            font-size: 14px;
        }
        
        /* Notification Overlay */
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.1);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .notification-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        /* User Profile Button */
        .btn-user {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-user:hover {
            background: #e9ecef;
            border-color: #adb5bd;
            color: #495057;
        }
        
        .user-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Dropdown Styles */
        .dropdown-menu {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 8px 0;
            margin-top: 8px;
            min-width: 200px;
        }
        
        .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            color: #495057;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .dropdown-item:hover {
            background: #f8f9fa;
            color: #2c3e50;
        }
        
        .dropdown-item i {
            width: 16px;
            font-size: 14px;
        }
        
        .dropdown-divider {
            margin: 8px 0;
            border-color: #e9ecef;
        }
        
        /* Fixed Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 2px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        /* Sidebar Header */
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-header .logo {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }
        
        .sidebar-header h5 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 18px;
        }
        
        .sidebar-header small {
            color: rgba(255,255,255,0.7);
            font-size: 12px;
        }
        
        /* User Profile in Sidebar */
        .user-profile {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            margin: 15px;
            color: white;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-weight: 600;
        }
        
        .user-info h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }
        
        .user-info small {
            color: rgba(255,255,255,0.7);
            font-size: 12px;
        }
        
        .main-content {
            margin-left: 280px;
            background-color: #f8f9fa;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .theme-selector {
            position: fixed;
            top: 50%;
            right: -200px;
            transform: translateY(-50%);
            background: white;
            border-radius: 10px 0 0 10px;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
            transition: right 0.3s ease;
            z-index: 1000;
        }
        
        .theme-selector.open {
            right: 0;
        }
        
        .theme-toggle {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px 0 0 10px;
            padding: 15px 10px;
            cursor: pointer;
            z-index: 1001;
        }
        
        .theme-color {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin: 5px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .theme-color.active {
            border-color: #333;
            transform: scale(1.1);
        }
        
        .theme-color.blue { background: #007bff; }
        .theme-color.green { background: #28a745; }
        .theme-color.red { background: #dc3545; }
        .theme-color.purple { background: #6f42c1; }
        .theme-color.classic { background: #343a40; }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                width: 280px;
                z-index: 1000;
                transition: left 0.3s ease;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .header-content {
                padding: 12px 16px;
            }
            
            .page-title {
                font-size: 20px;
            }
            
            .header-right {
                gap: 8px;
            }
            
            .btn-header {
                padding: 6px 10px;
                font-size: 13px;
            }
            
            .btn-user {
                padding: 6px 12px;
                font-size: 13px;
            }
            
            .user-avatar {
                width: 20px;
                height: 20px;
                font-size: 11px;
            }
        }
        
        @media (max-width: 576px) {
            .header-content {
                flex-direction: column;
                gap: 12px;
                padding: 16px;
            }
            
            .header-left,
            .header-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .page-title {
                font-size: 18px;
            }
            
            /* Mobile notification popup */
            .notification-popup {
                top: 70px;
                right: 10px;
                left: 10px;
                width: auto;
                max-width: none;
            }
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            filter: brightness(0.9);
        }
    </style>
</head>
<body>
            <!-- Fixed Sidebar -->
            <nav class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="logo">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <h5><?php echo APP_NAME; ?></h5>
                    <small>v<?php echo APP_VERSION; ?></small>
                </div>
                
                <!-- User Profile -->
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['full_name'] ?? 'U', 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <h6><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></h6>
                    </div>
                </div>
                    
                    <ul class="nav flex-column">
                        <?php if (in_array('dashboard', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                               href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i>Dashboard
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('products', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>" 
                               href="products.php">
                                <i class="fas fa-box"></i>Products
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('invoices', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'invoice.php' ? 'active' : ''; ?>" 
                               href="invoice.php">
                                <i class="fas fa-receipt"></i>New Invoice
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sales_history.php' ? 'active' : ''; ?>" 
                               href="sales_history.php">
                                <i class="fas fa-history"></i>Sales History
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('customers', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>" 
                               href="customers.php">
                                <i class="fas fa-users"></i>Customers
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('reports', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" 
                               href="reports.php">
                                <i class="fas fa-chart-bar"></i>Revenue Reports
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('users', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" 
                               href="users.php">
                                <i class="fas fa-user-cog"></i>Users
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('settings', $permissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>" 
                               href="settings.php">
                                <i class="fas fa-cog"></i>Settings
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="main-content">
                <!-- Professional Top Header -->
                <div class="top-header">
                    <div class="header-content">
                        <div class="header-left">
                            <button class="btn btn-outline-secondary d-md-none" type="button" onclick="toggleSidebar()">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h1 class="page-title"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                        </div>
                        
                        <div class="header-right">
                            <!-- Notifications -->
                            <button class="btn-header btn-notification" type="button" onclick="toggleNotificationPopup()">
                                <i class="fas fa-bell"></i>
                                <?php if ($unread_count > 0): ?>
                                    <span class="notification-badge"><?php echo $unread_count; ?></span>
                                <?php endif; ?>
                            </button>
                            
                            <!-- Dark Mode Toggle -->
                            <button class="btn-header" onclick="toggleDarkMode()">
                                <i class="fas fa-moon" id="darkModeIcon"></i>
                            </button>
                            
                            <!-- User Menu -->
                            <div class="dropdown">
                                <button class="btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <div class="user-avatar">
                                        <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                                    </div>
                                    <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-edit"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="auth/logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Page Content -->
                <div class="container-fluid p-4">
                
                <!-- Notification Popup -->
                <div class="notification-overlay" id="notificationOverlay" onclick="closeNotificationPopup()"></div>
                <div class="notification-popup" id="notificationPopup">
                    <div class="notification-header">
                        <h5 class="notification-title">Notifications</h5>
                        <button class="notification-close" onclick="closeNotificationPopup()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="notification-body">
                        <?php if (empty($notifications)): ?>
                            <div class="notification-empty">
                                <i class="fas fa-bell-slash"></i>
                                <p>No notifications</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($notifications as $notification): ?>
                                <div class="notification-item" onclick="markAsRead(<?php echo $notification['id']; ?>)">
                                    <div class="notification-icon <?php echo $notification['type']; ?>">
                                        <i class="fas fa-<?php echo $notification['type'] == 'success' ? 'check-circle' : ($notification['type'] == 'warning' ? 'exclamation-triangle' : ($notification['type'] == 'error' ? 'times-circle' : 'info-circle')); ?>"></i>
                                    </div>
                                    <div class="notification-content">
                                        <h6><?php echo htmlspecialchars($notification['title']); ?></h6>
                                        <p><?php echo htmlspecialchars($notification['message']); ?></p>
                                        <p class="notification-time"><?php echo date('M j, Y g:i A', strtotime($notification['created_at'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($notifications)): ?>
                        <div class="notification-footer">
                            <a href="notifications.php">View All Notifications</a>
                        </div>
                    <?php endif; ?>
                </div>
    
    <script>
        // Dark mode toggle
        function toggleDarkMode() {
            const body = document.body;
            const icon = document.getElementById('darkModeIcon');
            
            if (body.classList.contains('dark-mode')) {
                body.classList.remove('dark-mode');
                icon.className = 'fas fa-moon';
                localStorage.setItem('darkMode', 'false');
            } else {
                body.classList.add('dark-mode');
                icon.className = 'fas fa-sun';
                localStorage.setItem('darkMode', 'true');
            }
        }
        
        // Load dark mode preference
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode');
            const icon = document.getElementById('darkModeIcon');
            
            if (darkMode === 'true') {
                document.body.classList.add('dark-mode');
                icon.className = 'fas fa-sun';
            }
        });
        
        // Notification popup functions
        function toggleNotificationPopup() {
            const popup = document.getElementById('notificationPopup');
            const overlay = document.getElementById('notificationOverlay');
            
            if (popup.classList.contains('show')) {
                closeNotificationPopup();
            } else {
                openNotificationPopup();
            }
        }
        
        function openNotificationPopup() {
            const popup = document.getElementById('notificationPopup');
            const overlay = document.getElementById('notificationOverlay');
            
            popup.classList.add('show');
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        
        function closeNotificationPopup() {
            const popup = document.getElementById('notificationPopup');
            const overlay = document.getElementById('notificationOverlay');
            
            popup.classList.remove('show');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
        
        // Mark notification as read
        function markAsRead(notificationId) {
            fetch('ajax/mark_notification_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notification_id: notificationId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update notification badge count
                    updateNotificationBadge();
                    // Remove the notification item from the popup
                    const notificationItem = document.querySelector(`[onclick="markAsRead(${notificationId})"]`);
                    if (notificationItem) {
                        notificationItem.style.opacity = '0.5';
                        notificationItem.style.pointerEvents = 'none';
                    }
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }
        
        // Update notification badge count
        function updateNotificationBadge() {
            fetch('ajax/get_notification_count.php')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.notification-badge');
                if (data.count > 0) {
                    if (badge) {
                        badge.textContent = data.count;
                    } else {
                        // Create badge if it doesn't exist
                        const bellButton = document.querySelector('.btn-notification');
                        const newBadge = document.createElement('span');
                        newBadge.className = 'notification-badge';
                        newBadge.textContent = data.count;
                        bellButton.appendChild(newBadge);
                    }
                } else {
                    if (badge) {
                        badge.remove();
                    }
                }
            })
            .catch(error => {
                console.error('Error updating notification count:', error);
            });
        }
        
        // Close popup when clicking outside
        document.addEventListener('click', function(event) {
            const popup = document.getElementById('notificationPopup');
            const overlay = document.getElementById('notificationOverlay');
            
            if (event.target === overlay) {
                closeNotificationPopup();
            }
        });
        
        // Close popup with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeNotificationPopup();
            }
        });
        
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('[data-bs-target="#sidebar"]');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    </script>
