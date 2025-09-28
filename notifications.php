<?php
$page_title = 'All Notifications';
require_once 'includes/header.php';

// Get all notifications for the user
$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("
    SELECT * FROM notifications 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 50
");
$stmt->execute([$_SESSION['user_id']]);
$all_notifications = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Notifications</h5>
                <div class="btn-group">
                    <button class="btn btn-outline-primary btn-sm" onclick="markAllAsRead()">
                        <i class="fas fa-check-double me-1"></i>Mark All Read
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="clearAllNotifications()">
                        <i class="fas fa-trash me-1"></i>Clear All
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($all_notifications)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No notifications</h5>
                        <p class="text-muted">You're all caught up!</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($all_notifications as $notification): ?>
                            <div class="list-group-item notification-list-item <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>" 
                                 onclick="markAsRead(<?php echo $notification['id']; ?>)">
                                <div class="d-flex align-items-start">
                                    <div class="notification-icon <?php echo $notification['type']; ?> me-3">
                                        <i class="fas fa-<?php echo $notification['type'] == 'success' ? 'check-circle' : ($notification['type'] == 'warning' ? 'exclamation-triangle' : ($notification['type'] == 'error' ? 'times-circle' : 'info-circle')); ?>"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <h6 class="mb-1 <?php echo $notification['is_read'] ? 'text-muted' : 'fw-bold'; ?>">
                                                <?php echo htmlspecialchars($notification['title']); ?>
                                            </h6>
                                            <small class="text-muted">
                                                <?php echo date('M j, Y g:i A', strtotime($notification['created_at'])); ?>
                                            </small>
                                        </div>
                                        <p class="mb-1 <?php echo $notification['is_read'] ? 'text-muted' : ''; ?>">
                                            <?php echo htmlspecialchars($notification['message']); ?>
                                        </p>
                                        <?php if (!$notification['is_read']): ?>
                                            <span class="badge bg-primary">New</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.notification-list-item {
    cursor: pointer;
    transition: all 0.2s ease;
    border-left: 4px solid transparent;
}

.notification-list-item:hover {
    background-color: #f8f9fa;
}

.notification-list-item.unread {
    background-color: #f8f9fa;
    border-left-color: var(--primary-color);
}

.notification-list-item.read {
    opacity: 0.7;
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
</style>

<script>
function markAllAsRead() {
    if (confirm('Mark all notifications as read?')) {
        fetch('ajax/mark_all_notifications_read.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error marking notifications as read');
        });
    }
}

function clearAllNotifications() {
    if (confirm('Delete all notifications? This action cannot be undone.')) {
        fetch('ajax/clear_all_notifications.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing notifications');
        });
    }
}
</script>

<?php
require_once 'includes/footer.php';
?>
