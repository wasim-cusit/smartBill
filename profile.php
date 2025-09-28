<?php
$page_title = 'User Profile';
require_once 'includes/header.php';

try {
    // Get user information
    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception("User not found");
    }

    // Get user's role information
    $role_info = null;
    if ($user['role_id']) {
        $stmt = $conn->prepare("
            SELECT r.role_name, r.description 
            FROM roles r 
            WHERE r.id = ?
        ");
        $stmt->execute([$user['role_id']]);
        $role_info = $stmt->fetch();
    }

    // Get user's permissions
    $permissions = [];
    if ($user['role_id']) {
        $stmt = $conn->prepare("
            SELECT permission 
            FROM role_permissions 
            WHERE role_id = ?
        ");
        $stmt->execute([$user['role_id']]);
        $permissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

} catch (Exception $e) {
    // Log the error and redirect to error page
    error_log("Profile page error: " . $e->getMessage());
    header("Location: error.php?code=500&message=" . urlencode($e->getMessage()));
    exit();
}
?>

<div class="row">
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card profile-card">
            <div class="card-body text-center">
                <div class="profile-avatar">
                    <div class="avatar-circle">
                        <?php echo strtoupper(substr($user['full_name'] ?? 'U', 0, 2)); ?>
                    </div>
                    <div class="avatar-status online"></div>
                </div>
                <h4 class="profile-name"><?php echo htmlspecialchars($user['full_name'] ?? 'Unknown User'); ?></h4>
                <p class="profile-role"><?php echo htmlspecialchars($role_info['role_name'] ?? 'No Role'); ?></p>
                <p class="profile-email"><?php echo htmlspecialchars($user['email'] ?? 'No Email'); ?></p>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo date('j', strtotime($user['created_at'])); ?></div>
                        <div class="stat-label">Joined</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($permissions); ?></div>
                        <div class="stat-label">Permissions</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo date('M Y', strtotime($user['created_at'])); ?></div>
                        <div class="stat-label">Since</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <button class="btn btn-outline-primary w-100" onclick="editProfile()">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </button>
                    </div>
                    <div class="col-12 col-sm-6">
                        <button class="btn btn-outline-secondary w-100" onclick="changePassword()">
                            <i class="fas fa-key me-2"></i>Change Password
                        </button>
                    </div>
                    <div class="col-12 col-sm-6">
                        <button class="btn btn-outline-info w-100" onclick="viewActivity()">
                            <i class="fas fa-history me-2"></i>View Activity
                        </button>
                    </div>
                    <div class="col-12 col-sm-6">
                        <button class="btn btn-outline-warning w-100" onclick="exportData()">
                            <i class="fas fa-download me-2"></i>Export Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Profile Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Profile Information</h5>
            </div>
            <div class="card-body">
                <form id="profileForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($role_info['role_name'] ?? 'No Role'); ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-control d-flex align-items-center">
                                <span class="badge bg-success me-2">Active</span>
                                <span class="text-muted">Since <?php echo date('M j, Y', strtotime($user['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Bio</label>
                        <textarea class="form-control" name="bio" rows="3" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                            <i class="fas fa-undo me-2"></i>Reset
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="previewProfile()">
                            <i class="fas fa-eye me-2"></i>Preview
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Permissions & Access -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Permissions & Access</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Your Permissions</h6>
                        <div class="permissions-list">
                            <?php if (empty($permissions)): ?>
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-lock fa-2x mb-2"></i>
                                    <p>No permissions assigned</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($permissions as $permission): ?>
                                    <div class="permission-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span><?php echo ucwords(str_replace('_', ' ', $permission)); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Role Description</h6>
                        <div class="role-description">
                            <p class="text-muted">
                                <?php echo htmlspecialchars($role_info['description'] ?? 'No description available for this role.'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Security Settings -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Security Settings</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="security-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Password</h6>
                                    <small class="text-muted">Last changed: <?php echo date('M j, Y', strtotime($user['updated_at'])); ?></small>
                                </div>
                                <button class="btn btn-outline-primary btn-sm" onclick="changePassword()">
                                    <i class="fas fa-key me-1"></i>Change
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="security-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Two-Factor Authentication</h6>
                                    <small class="text-muted">Add an extra layer of security</small>
                                </div>
                                <button class="btn btn-outline-secondary btn-sm" onclick="setup2FA()">
                                    <i class="fas fa-shield-alt me-1"></i>Setup
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="security-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Login History</h6>
                                    <small class="text-muted">View recent login activity</small>
                                </div>
                                <button class="btn btn-outline-info btn-sm" onclick="viewLoginHistory()">
                                    <i class="fas fa-history me-1"></i>View
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="security-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Account Recovery</h6>
                                    <small class="text-muted">Set up recovery options</small>
                                </div>
                                <button class="btn btn-outline-warning btn-sm" onclick="setupRecovery()">
                                    <i class="fas fa-life-ring me-1"></i>Setup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-key me-2"></i>Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="changePasswordForm">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="savePassword()">Change Password</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Professional Profile Styles */
.profile-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.profile-avatar {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.avatar-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    font-weight: 700;
    margin: 0 auto;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.avatar-status {
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 3px solid white;
}

.avatar-status.online {
    background: #28a745;
}

.profile-name {
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 8px;
}

.profile-role {
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 8px;
}

.profile-email {
    color: #6c757d;
    font-size: 14px;
    margin-bottom: 20px;
}

.profile-stats {
    display: flex;
    justify-content: space-around;
    padding: 20px 0;
    border-top: 1px solid #e9ecef;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.permissions-list {
    max-height: 200px;
    overflow-y: auto;
}

.permission-item {
    display: flex;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f1f3f4;
}

.permission-item:last-child {
    border-bottom: none;
}

.security-item {
    padding: 16px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 16px;
}

.security-item:last-child {
    margin-bottom: 0;
}

.role-description {
    background: #f8f9fa;
    padding: 16px;
    border-radius: 8px;
    border-left: 4px solid var(--primary-color);
}

/* Form Enhancements */
.form-control {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(var(--primary-color), 0.25);
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

/* Button Enhancements */
.btn {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Card Enhancements */
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-bottom: 1px solid #dee2e6;
    border-radius: 15px 15px 0 0 !important;
    padding: 20px 25px;
}

.card-header h5, .card-header h6 {
    color: #2c3e50;
    font-weight: 700;
}

.card-body {
    padding: 25px;
}

/* Professional Enhancements */
.profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 20px 20px 0 0;
}

.profile-card {
    position: relative;
    overflow: hidden;
}

.profile-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    pointer-events: none;
}

.avatar-circle {
    position: relative;
    z-index: 2;
}

.avatar-circle::before {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 50%;
    z-index: -1;
    opacity: 0.3;
}

/* Enhanced Form Styling */
.form-control {
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-control:focus {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.form-control:not(:focus) {
    border-color: #e9ecef;
}

/* Enhanced Button Styling */
.btn {
    position: relative;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 8px;
    font-weight: 500;
    padding: 10px 20px;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn:hover::before {
    left: 100%;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 0.875rem;
}

.btn i {
    transition: transform 0.3s ease;
}

.btn:hover i {
    transform: scale(1.1);
}

/* Button Groups */
.d-flex.gap-2 {
    gap: 0.75rem !important;
}

/* Quick Actions Buttons */
.btn-outline-primary:hover {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.btn-outline-secondary:hover {
    background: #6c757d;
    border-color: #6c757d;
    color: white;
}

.btn-outline-info:hover {
    background: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-outline-warning:hover {
    background: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

/* Enhanced Card Styling */
.card {
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.card:hover::before {
    opacity: 1;
}

/* Professional Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.profile-card,
.card {
    animation: fadeInUp 0.6s ease-out;
}

.card:nth-child(2) {
    animation-delay: 0.1s;
}

.card:nth-child(3) {
    animation-delay: 0.2s;
}

.card:nth-child(4) {
    animation-delay: 0.3s;
}

/* Responsive Design */
@media (max-width: 768px) {
    .profile-stats {
        flex-direction: column;
        gap: 20px;
    }
    
    .avatar-circle {
        width: 100px;
        height: 100px;
        font-size: 30px;
    }
    
    .profile-name {
        font-size: 20px;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .profile-stats {
        padding: 15px 0;
    }
}

@media (max-width: 576px) {
    .profile-card .card-body {
        padding: 20px 15px;
    }
    
    .avatar-circle {
        width: 80px;
        height: 80px;
        font-size: 24px;
    }
    
    .profile-name {
        font-size: 18px;
    }
    
    .stat-number {
        font-size: 20px;
    }
}
</style>

<script>
// Profile form handling
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('ajax/update_profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Profile updated successfully!', 'success');
            location.reload();
        } else {
            showNotification('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating profile', 'error');
    });
});

// Quick action functions
function editProfile() {
    document.querySelectorAll('#profileForm input, #profileForm textarea').forEach(input => {
        input.disabled = false;
        input.style.backgroundColor = '#fff';
    });
    document.querySelector('#profileForm button[type="submit"]').style.display = 'inline-block';
}

function changePassword() {
    const modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
    modal.show();
}

function viewActivity() {
    showNotification('Activity log feature coming soon!', 'info');
}

function exportData() {
    showNotification('Data export feature coming soon!', 'info');
}

function setup2FA() {
    showNotification('Two-factor authentication setup coming soon!', 'info');
}

function previewProfile() {
    showNotification('Profile preview feature coming soon!', 'info');
}

function viewLoginHistory() {
    showNotification('Login history feature coming soon!', 'info');
}

function setupRecovery() {
    showNotification('Account recovery setup coming soon!', 'info');
}

function resetForm() {
    document.getElementById('profileForm').reset();
    location.reload();
}

function savePassword() {
    const form = document.getElementById('changePasswordForm');
    const formData = new FormData(form);
    
    if (formData.get('new_password') !== formData.get('confirm_password')) {
        showNotification('Passwords do not match!', 'error');
        return;
    }
    
    fetch('ajax/change_password.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Password changed successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
            form.reset();
        } else {
            showNotification('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error changing password', 'error');
    });
}

// Notification function
function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}
</script>

<?php
require_once 'includes/footer.php';
?>
