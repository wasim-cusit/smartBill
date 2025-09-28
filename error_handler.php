<?php
// Custom Error Handler for SmartBill POS System
// Developer: Engr. MUHAMMAD WASIM
// Contact: +92 334 2372772, muhammadwasim.cusit@gmail.com

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors directly
ini_set('log_errors', 1); // Log errors to file

// Custom error handler function
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    // Log the error
    error_log("Error: [$errno] $errstr in $errfile on line $errline");
    
    // Redirect to error page
    $error_url = "error.php?code=500&message=" . urlencode($errstr) . "&file=" . urlencode($errfile) . "&line=" . urlencode($errline);
    header("Location: $error_url");
    exit();
}

// Custom exception handler
function customExceptionHandler($exception) {
    // Log the exception
    error_log("Uncaught exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    
    // Redirect to error page
    $error_url = "error.php?code=500&message=" . urlencode($exception->getMessage()) . "&file=" . urlencode($exception->getFile()) . "&line=" . urlencode($exception->getLine());
    header("Location: $error_url");
    exit();
}

// Set the error handlers
set_error_handler("customErrorHandler");
set_exception_handler("customExceptionHandler");

// Function to handle 404 errors
function handle404() {
    http_response_code(404);
    header("Location: 404.php");
    exit();
}

// Function to handle 403 errors
function handle403($message = "Access Denied") {
    http_response_code(403);
    $error_url = "error.php?code=403&message=" . urlencode($message);
    header("Location: $error_url");
    exit();
}

// Function to handle 401 errors
function handle401($message = "Authentication Required") {
    http_response_code(401);
    $error_url = "error.php?code=401&message=" . urlencode($message);
    header("Location: $error_url");
    exit();
}

// Function to handle 500 errors
function handle500($message = "Internal Server Error") {
    http_response_code(500);
    $error_url = "error.php?code=500&message=" . urlencode($message);
    header("Location: $error_url");
    exit();
}

// Function to check if a file exists and handle 404
function checkFileExists($file_path) {
    if (!file_exists($file_path)) {
        handle404();
    }
}

// Function to check database connection
function checkDatabaseConnection() {
    try {
        require_once __DIR__ . '/config/database.php';
        $db = new Database();
        $conn = $db->getConnection();
        return true;
    } catch (Exception $e) {
        handle500("Database connection failed: " . $e->getMessage());
        return false;
    }
}

// Function to log errors with developer info
function logError($message, $context = []) {
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'message' => $message,
        'context' => $context,
        'developer' => 'Engr. MUHAMMAD WASIM',
        'contact' => '+92 334 2372772',
        'email' => 'muhammadwasim.cusit@gmail.com'
    ];
    
    error_log("SmartBill Error: " . json_encode($log_entry));
}

// Function to send error notification to developer (if needed)
function notifyDeveloper($error_message, $error_file, $error_line) {
    // This could be implemented to send email notifications
    // For now, just log the error
    logError("Critical Error", [
        'message' => $error_message,
        'file' => $error_file,
        'line' => $error_line
    ]);
}

// Register shutdown function to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        logError("Fatal Error", $error);
        handle500("A fatal error occurred: " . $error['message']);
    }
});
?>
