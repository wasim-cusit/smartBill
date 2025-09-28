<?php
$page_title = 'Error Pages Test';
require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Professional Error Pages Test</h5>
            </div>
            <div class="card-body">
                <h4>🚨 Professional Error Pages</h4>
                <p class="lead">The error handling system has been designed with professional pages and comprehensive developer information.</p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>✨ Professional Features:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Professional error page design
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Developer contact information
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Multiple error code support
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Interactive navigation options
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Mobile-responsive design
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Custom error handler
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>🎨 Design Elements:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-palette text-primary me-2"></i>
                                Gradient backgrounds
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-border-all text-info me-2"></i>
                                Rounded corners and shadows
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-warning me-2"></i>
                                Mobile-responsive layout
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-eye text-success me-2"></i>
                                Professional typography
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-rocket text-danger me-2"></i>
                                Smooth animations
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-shield-alt text-secondary me-2"></i>
                                Developer information
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>🚀 Error Page Types:</h5>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                        <h6>400 - Bad Request</h6>
                                        <p class="text-muted small">Client error handling</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-lock fa-2x text-danger mb-2"></i>
                                        <h6>401 - Unauthorized</h6>
                                        <p class="text-muted small">Authentication required</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-ban fa-2x text-danger mb-2"></i>
                                        <h6>403 - Forbidden</h6>
                                        <p class="text-muted small">Access denied</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-search fa-2x text-info mb-2"></i>
                                        <h6>404 - Not Found</h6>
                                        <p class="text-muted small">Page not found</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Error Page Specifications:</h6>
                    <ul class="mb-0">
                        <li><strong>Design:</strong> Professional gradient backgrounds with clean typography</li>
                        <li><strong>Developer Info:</strong> Engr. MUHAMMAD WASIM (+92 334 2372772)</li>
                        <li><strong>Navigation:</strong> Go back, dashboard, try again buttons</li>
                        <li><strong>Error Details:</strong> File, line, and message information</li>
                        <li><strong>404 Features:</strong> Quick links and search functionality</li>
                        <li><strong>Responsive:</strong> Mobile-optimized layouts</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <h5>Test the Professional Error Pages</h5>
                    <p class="text-muted">Click the buttons below to test different error scenarios</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="error.php?code=400&message=Bad Request" class="btn btn-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>Test 400 Error
                        </a>
                        <a href="error.php?code=401&message=Unauthorized" class="btn btn-danger">
                            <i class="fas fa-lock me-2"></i>Test 401 Error
                        </a>
                        <a href="error.php?code=403&message=Forbidden" class="btn btn-danger">
                            <i class="fas fa-ban me-2"></i>Test 403 Error
                        </a>
                        <a href="404.php" class="btn btn-info">
                            <i class="fas fa-search me-2"></i>Test 404 Page
                        </a>
                        <a href="error.php?code=500&message=Internal Server Error" class="btn btn-danger">
                            <i class="fas fa-server me-2"></i>Test 500 Error
                        </a>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-4">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Developer Information:</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Name:</strong> Engr. MUHAMMAD WASIM
                        </div>
                        <div class="col-md-4">
                            <strong>Mobile:</strong> +92 334 2372772
                        </div>
                        <div class="col-md-4">
                            <strong>Email:</strong> muhammadwasim.cusit@gmail.com
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-success mt-4">
                    <h6><i class="fas fa-check-circle me-2"></i>Error Handling Features:</h6>
                    <ol class="mb-0">
                        <li><strong>Custom Error Handler:</strong> Catches all PHP errors and exceptions</li>
                        <li><strong>Professional Pages:</strong> Clean, modern error page designs</li>
                        <li><strong>Developer Contact:</strong> Clear contact information for support</li>
                        <li><strong>Navigation Options:</strong> Multiple ways to recover from errors</li>
                        <li><strong>Error Logging:</strong> Comprehensive error logging system</li>
                        <li><strong>Mobile Responsive:</strong> Works perfectly on all devices</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
