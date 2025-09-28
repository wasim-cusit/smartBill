<?php
// Set 404 status code
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - SmartBill POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #0056b3;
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
        
        .not-found-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            padding: 60px 40px;
            text-align: center;
            max-width: 700px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .not-found-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
        
        .not-found-icon {
            font-size: 120px;
            color: #17a2b8;
            margin-bottom: 30px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }
        
        .not-found-code {
            font-size: 72px;
            font-weight: 700;
            color: #17a2b8;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .not-found-title {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .not-found-description {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .not-found-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }
        
        .btn-not-found {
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
        
        .quick-links {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            text-align: left;
        }
        
        .quick-links h6 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: #495057;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .link-item:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .link-item i {
            font-size: 18px;
            width: 20px;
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
        
        .search-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .search-box h6 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .search-input {
            display: flex;
            gap: 10px;
        }
        
        .search-input input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .search-input button {
            padding: 10px 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .search-input button:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
        }
        
        @media (max-width: 768px) {
            .not-found-container {
                padding: 40px 20px;
            }
            
            .not-found-icon {
                font-size: 80px;
            }
            
            .not-found-code {
                font-size: 48px;
            }
            
            .not-found-title {
                font-size: 28px;
            }
            
            .not-found-description {
                font-size: 16px;
            }
            
            .not-found-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-not-found {
                width: 100%;
                max-width: 300px;
            }
            
            .links-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="not-found-container">
        <div class="not-found-icon">
            <i class="fas fa-search"></i>
        </div>
        
        <div class="not-found-code">404</div>
        <h1 class="not-found-title">Page Not Found</h1>
        <p class="not-found-description">
            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>
        
        <div class="not-found-actions">
            <a href="javascript:history.back()" class="btn btn-not-found btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </a>
            <a href="dashboard.php" class="btn btn-not-found btn-primary">
                <i class="fas fa-home me-2"></i>Go to Dashboard
            </a>
            <a href="javascript:location.reload()" class="btn btn-not-found btn-outline-primary">
                <i class="fas fa-redo me-2"></i>Try Again
            </a>
        </div>
        
        <div class="quick-links">
            <h6><i class="fas fa-link me-2"></i>Quick Links</h6>
            <div class="links-grid">
                <a href="dashboard.php" class="link-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="products.php" class="link-item">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
                <a href="invoice.php" class="link-item">
                    <i class="fas fa-receipt"></i>
                    <span>New Invoice</span>
                </a>
                <a href="customers.php" class="link-item">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
                <a href="reports.php" class="link-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
                <a href="profile.php" class="link-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
            </div>
        </div>
        
        <div class="search-box">
            <h6><i class="fas fa-search me-2"></i>Search SmartBill</h6>
            <div class="search-input">
                <input type="text" placeholder="Search for products, invoices, customers..." id="searchInput">
                <button onclick="performSearch()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        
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
    <script>
        function performSearch() {
            const searchTerm = document.getElementById('searchInput').value.trim();
            if (searchTerm) {
                // Redirect to search results or products page with search term
                window.location.href = `products.php?search=${encodeURIComponent(searchTerm)}`;
            }
        }
        
        // Allow Enter key to trigger search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
        
        // Add some interactive effects
        document.querySelectorAll('.link-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
