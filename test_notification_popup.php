<?php
$page_title = 'Professional Notification Popup Test';
require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Professional Notification Popup System</h5>
            </div>
            <div class="card-body">
                <h4>🔔 Professional Notification Popup</h4>
                <p class="lead">The notification system has been redesigned with a modern popup in the top-right corner.</p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>✨ Professional Features:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Top-right popup positioning
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Smooth slide-in animation
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Professional notification cards
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Color-coded notification types
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Click to mark as read
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Overlay background
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>🎨 Design Elements:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-palette text-primary me-2"></i>
                                Clean white popup background
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-border-all text-info me-2"></i>
                                Subtle shadows and borders
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-warning me-2"></i>
                                Mobile-responsive design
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
                                <i class="fas fa-times text-secondary me-2"></i>
                                Easy close functionality
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>🚀 Notification Types:</h5>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div class="notification-icon success mx-auto mb-2">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <h6>Success</h6>
                                        <p class="text-muted small">Green background for success messages</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div class="notification-icon warning mx-auto mb-2">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <h6>Warning</h6>
                                        <p class="text-muted small">Yellow background for warnings</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div class="notification-icon info mx-auto mb-2">
                                            <i class="fas fa-info-circle"></i>
                                        </div>
                                        <h6>Info</h6>
                                        <p class="text-muted small">Blue background for information</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div class="notification-icon error mx-auto mb-2">
                                            <i class="fas fa-times-circle"></i>
                                        </div>
                                        <h6>Error</h6>
                                        <p class="text-muted small">Red background for errors</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Popup Specifications:</h6>
                    <ul class="mb-0">
                        <li><strong>Position:</strong> Fixed top-right corner (80px from top, 20px from right)</li>
                        <li><strong>Size:</strong> 350px width, max 500px height</li>
                        <li><strong>Animation:</strong> Slide-in from right with smooth transition</li>
                        <li><strong>Background:</strong> White with subtle shadow</li>
                        <li><strong>Close Options:</strong> X button, overlay click, or Escape key</li>
                        <li><strong>Responsive:</strong> Adapts to mobile screens</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <h5>Test the Notification Popup</h5>
                    <p class="text-muted">Click the bell icon in the header to see the professional popup</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <button class="btn btn-primary" onclick="toggleNotificationPopup()">
                            <i class="fas fa-bell me-2"></i>Open Notifications
                        </button>
                        <button class="btn btn-success" onclick="addTestNotification()">
                            <i class="fas fa-plus me-2"></i>Add Test Notification
                        </button>
                        <button class="btn btn-info" onclick="updateNotificationBadge()">
                            <i class="fas fa-sync me-2"></i>Update Badge Count
                        </button>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-4">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>How to Use:</h6>
                    <ol class="mb-0">
                        <li><strong>Open Popup:</strong> Click the bell icon in the header</li>
                        <li><strong>View Notifications:</strong> Scroll through the notification list</li>
                        <li><strong>Mark as Read:</strong> Click on any notification to mark it as read</li>
                        <li><strong>Close Popup:</strong> Click the X button, overlay, or press Escape</li>
                        <li><strong>Badge Count:</strong> Red badge shows unread notification count</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Add test notification function
function addTestNotification() {
    // This would typically make an AJAX call to add a test notification
    alert('Test notification added! Check the bell icon for the new notification.');
}

// Test the popup functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Notification popup system loaded successfully!');
    console.log('Click the bell icon in the header to test the popup');
});
</script>

<?php
require_once 'includes/footer.php';
?>
