<?php
// Get error details
$error_code = $_GET['code'] ?? '500';
$error_message = $_GET['message'] ?? 'An unexpected error occurred';
$error_file = $_GET['file'] ?? '';
$error_line = $_GET['line'] ?? '';

// Set appropriate HTTP status code
http_response_code(intval($error_code));

// Define error details
$error_details = [
    '400' => [
        'title' => 'Bad Request',
        'description' => 'The server cannot process the request due to a client error.',
        'icon' => 'fas fa-exclamation-triangle',
        'color' => 'warning'
    ],
    '401' => [
        'title' => 'Unauthorized',
        'description' => 'You need to authenticate to access this resource.',
        'icon' => 'fas fa-lock',
        'color' => 'danger'
    ],
    '403' => [
        'title' => 'Forbidden',
        'description' => 'You do not have permission to access this resource.',
        'icon' => 'fas fa-ban',
        'color' => 'danger'
    ],
    '404' => [
        'title' => 'Page Not Found',
        'description' => 'The page you are looking for does not exist.',
        'icon' => 'fas fa-search',
        'color' => 'info'
    ],
    '500' => [
        'title' => 'Internal Server Error',
        'description' => 'Something went wrong on our end. We are working to fix it.',
        'icon' => 'fas fa-server',
        'color' => 'danger'
    ],
    '503' => [
        'title' => 'Service Unavailable',
        'description' => 'The service is temporarily unavailable. Please try again later.',
        'icon' => 'fas fa-tools',
        'color' => 'warning'
    ]
];

$current_error = $error_details[$error_code] ?? $error_details['500'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_error['title']; ?> - SmartBill POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #0056b3;
            --error-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        
        .error-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .error-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
        
        .error-icon {
            font-size: 120px;
            color: var(--<?php echo $current_error['color']; ?>-color);
            margin-bottom: 30px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }
        
        .error-code {
            font-size: 72px;
            font-weight: 700;
            color: var(--<?php echo $current_error['color']; ?>-color);
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .error-title {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .error-description {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .error-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }
        
        .btn-error {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            color: white;
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        .developer-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            border-left: 4px solid var(--primary-color);
        }
        
        .developer-info h6 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .developer-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .developer-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .developer-item i {
            color: var(--primary-color);
            font-size: 18px;
            width: 20px;
        }
        
        .developer-item span {
            color: #495057;
            font-weight: 500;
        }
        
        .error-details {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            text-align: left;
        }
        
        .error-details h6 {
            color: #856404;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .error-details p {
            color: #856404;
            margin: 5px 0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .error-container {
                padding: 40px 20px;
            }
            
            .error-icon {
                font-size: 80px;
            }
            
            .error-code {
                font-size: 48px;
            }
            
            .error-title {
                font-size: 28px;
            }
            
            .error-description {
                font-size: 16px;
            }
            
            .error-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-error {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="<?php echo $current_error['icon']; ?>"></i>
        </div>
        
        <div class="error-code"><?php echo $error_code; ?></div>
        <h1 class="error-title"><?php echo $current_error['title']; ?></h1>
        <p class="error-description"><?php echo $current_error['description']; ?></p>
        
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-error btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </a>
            <a href="dashboard.php" class="btn btn-error btn-primary">
                <i class="fas fa-home me-2"></i>Go to Dashboard
            </a>
            <a href="javascript:location.reload()" class="btn btn-error btn-outline-primary">
                <i class="fas fa-redo me-2"></i>Try Again
            </a>
        </div>
        
        <?php if ($error_file && $error_line): ?>
        <div class="error-details">
            <h6><i class="fas fa-bug me-2"></i>Error Details</h6>
            <p><strong>File:</strong> <?php echo htmlspecialchars($error_file); ?></p>
            <p><strong>Line:</strong> <?php echo htmlspecialchars($error_line); ?></p>
            <p><strong>Message:</strong> <?php echo htmlspecialchars($error_message); ?></p>
        </div>
        <?php endif; ?>
        
        <div class="developer-info">
            <h6><i class="fas fa-code me-2"></i>Developer Information</h6>
            <div class="developer-details">
                <div class="developer-item">
                    <i class="fas fa-user"></i>
                    <span>Engr. MUHAMMAD WASIM</span>
                </div>
                <div class="developer-item">
                    <i class="fas fa-phone"></i>
                    <span>+92 334 2372772</span>
                </div>
                <div class="developer-item">
                    <i class="fas fa-envelope"></i>
                    <span>muhammadwasim.cusit@gmail.com</span>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
