<?php
require_once __DIR__ . '/../config/config.php';

// Add logout notification
if (isLoggedIn()) {
    addNotification($_SESSION['user_id'], 'Logout', 'You have been logged out successfully', 'info');
}

// Destroy session
session_destroy();

// Redirect to login
redirect('auth/login.php');
?>
