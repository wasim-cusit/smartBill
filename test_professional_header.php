<?php
$page_title = 'Professional Header Test';
require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Professional Header Design</h5>
            </div>
            <div class="card-body">
                <h4>🎯 Professional Header Design</h4>
                <p class="lead">The header has been redesigned to match modern professional standards with clean, minimal styling.</p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>✨ Professional Features:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Clean, minimal button design
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Professional notification badge
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                User avatar with initials
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Subtle hover effects
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Consistent spacing and typography
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>🎨 Design Elements:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-palette text-primary me-2"></i>
                                Light gray button backgrounds
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-border-all text-info me-2"></i>
                                Subtle borders and shadows
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-warning me-2"></i>
                                Mobile-responsive design
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-eye text-success me-2"></i>
                                Professional color scheme
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-rocket text-danger me-2"></i>
                                Modern typography
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>🚀 Header Components:</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-bell fa-2x text-primary mb-2"></i>
                                        <h6>Notifications</h6>
                                        <p class="text-muted small">Bell icon with red badge for unread notifications</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-moon fa-2x text-secondary mb-2"></i>
                                        <h6>Dark Mode</h6>
                                        <p class="text-muted small">Toggle between light and dark themes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user fa-2x text-success mb-2"></i>
                                        <h6>User Profile</h6>
                                        <p class="text-muted small">User avatar with name and dropdown menu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Design Specifications:</h6>
                    <ul class="mb-0">
                        <li><strong>Button Style:</strong> Light gray background (#f8f9fa) with subtle borders</li>
                        <li><strong>Hover Effect:</strong> Slight elevation and color change</li>
                        <li><strong>Notification Badge:</strong> Red circular badge with white border</li>
                        <li><strong>User Avatar:</strong> Circular avatar with user's initial</li>
                        <li><strong>Typography:</strong> Clean, readable fonts with proper hierarchy</li>
                        <li><strong>Spacing:</strong> Consistent 12px gaps between elements</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <h5>Test the Professional Header</h5>
                    <p class="text-muted">Navigate to different pages to see the header in action</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="dashboard.php" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="products.php" class="btn btn-success">
                            <i class="fas fa-box me-2"></i>Products
                        </a>
                        <a href="invoice.php" class="btn btn-info">
                            <i class="fas fa-receipt me-2"></i>New Invoice
                        </a>
                        <a href="reports.php" class="btn btn-warning">
                            <i class="fas fa-chart-bar me-2"></i>Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
