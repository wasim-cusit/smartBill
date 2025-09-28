<?php
$page_title = 'User Management';
require_once 'includes/header.php';

if (!hasPermission('users')) {
    echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
    require_once 'includes/footer.php';
    exit;
}

$db = new Database();
$conn = $db->getConnection();

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $username = sanitize($_POST['username']);
                $email = sanitize($_POST['email']);
                $password = $_POST['password'];
                $full_name = sanitize($_POST['full_name']);
                $role_id = intval($_POST['role_id']);
                
                if (strlen($password) < PASSWORD_MIN_LENGTH) {
                    echo '<div class="alert alert-danger">Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long!</div>';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    $stmt = $conn->prepare("
                        INSERT INTO users (username, email, password, full_name, role_id) 
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    
                    if ($stmt->execute([$username, $email, $hashed_password, $full_name, $role_id])) {
                        addNotification($_SESSION['user_id'], 'User Added', "User '$full_name' has been added successfully", 'success');
                        echo '<div class="alert alert-success">User added successfully!</div>';
                    } else {
                        echo '<div class="alert alert-danger">Failed to add user! Username or email may already exist.</div>';
                    }
                }
                break;
                
            case 'edit':
                $id = intval($_POST['id']);
                $username = sanitize($_POST['username']);
                $email = sanitize($_POST['email']);
                $full_name = sanitize($_POST['full_name']);
                $role_id = intval($_POST['role_id']);
                $password = $_POST['password'];
                
                if (!empty($password)) {
                    if (strlen($password) < PASSWORD_MIN_LENGTH) {
                        echo '<div class="alert alert-danger">Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long!</div>';
                        break;
                    }
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("
                        UPDATE users 
                        SET username = ?, email = ?, password = ?, full_name = ?, role_id = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$username, $email, $hashed_password, $full_name, $role_id, $id]);
                } else {
                    $stmt = $conn->prepare("
                        UPDATE users 
                        SET username = ?, email = ?, full_name = ?, role_id = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$username, $email, $full_name, $role_id, $id]);
                }
                
                if ($stmt->rowCount() > 0) {
                    addNotification($_SESSION['user_id'], 'User Updated', "User '$full_name' has been updated successfully", 'success');
                    echo '<div class="alert alert-success">User updated successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to update user!</div>';
                }
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                
                // Prevent deleting own account
                if ($id == $_SESSION['user_id']) {
                    echo '<div class="alert alert-danger">You cannot delete your own account!</div>';
                } else {
                    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                    if ($stmt->execute([$id])) {
                        addNotification($_SESSION['user_id'], 'User Deleted', 'User has been deleted successfully', 'info');
                        echo '<div class="alert alert-success">User deleted successfully!</div>';
                    } else {
                        echo '<div class="alert alert-danger">Failed to delete user!</div>';
                    }
                }
                break;
        }
    }
}

// Get users with roles
$stmt = $conn->prepare("
    SELECT u.*, r.role_name 
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    ORDER BY u.created_at DESC
");
$stmt->execute();
$users = $stmt->fetchAll();

// Get roles for dropdown
$stmt = $conn->prepare("SELECT * FROM roles ORDER BY role_name");
$stmt->execute();
$roles = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">User Management</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-plus me-2"></i>Add User
                </button>
            </div>
            <div class="card-body">
                <!-- Users Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Theme</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></div>
                                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                            <small class="text-primary">(You)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['role_name'] == 'Admin' ? 'danger' : ($user['role_name'] == 'Manager' ? 'warning' : 'info'); ?>">
                                            <?php echo htmlspecialchars($user['role_name']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo ucfirst($user['theme_preference']); ?></span>
                                        <?php if ($user['dark_mode']): ?>
                                            <span class="badge bg-dark">Dark</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($user['updated_at'])); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteUser(<?php echo $user['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="text-muted">Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role_id" class="form-label">Role *</label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['role_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="edit_username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="edit_password" name="password">
                            <small class="text-muted">Leave empty to keep current password</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_role_id" class="form-label">Role *</label>
                            <select class="form-select" id="edit_role_id" name="role_id" required>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['role_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script>
function editUser(user) {
    document.getElementById("edit_id").value = user.id;
    document.getElementById("edit_username").value = user.username;
    document.getElementById("edit_email").value = user.email;
    document.getElementById("edit_full_name").value = user.full_name;
    document.getElementById("edit_role_id").value = user.role_id;
    
    new bootstrap.Modal(document.getElementById("editUserModal")).show();
}

function deleteUser(id) {
    confirmAction("Are you sure you want to delete this user?", function() {
        const form = document.createElement("form");
        form.method = "POST";
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    });
}
</script>';

require_once 'includes/footer.php';
?>
