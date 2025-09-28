<?php
$page_title = 'Customer Management';
require_once 'includes/header.php';

if (!hasPermission('customers')) {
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
                $name = sanitize($_POST['name']);
                $phone = sanitize($_POST['phone']);
                $email = sanitize($_POST['email']);
                $address = sanitize($_POST['address']);
                
                $stmt = $conn->prepare("
                    INSERT INTO customers (name, phone, email, address) 
                    VALUES (?, ?, ?, ?)
                ");
                
                if ($stmt->execute([$name, $phone, $email, $address])) {
                    addNotification($_SESSION['user_id'], 'Customer Added', "Customer '$name' has been added successfully", 'success');
                    echo '<div class="alert alert-success">Customer added successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to add customer!</div>';
                }
                break;
                
            case 'edit':
                $id = intval($_POST['id']);
                $name = sanitize($_POST['name']);
                $phone = sanitize($_POST['phone']);
                $email = sanitize($_POST['email']);
                $address = sanitize($_POST['address']);
                
                $stmt = $conn->prepare("
                    UPDATE customers 
                    SET name = ?, phone = ?, email = ?, address = ?
                    WHERE id = ?
                ");
                
                if ($stmt->execute([$name, $phone, $email, $address, $id])) {
                    addNotification($_SESSION['user_id'], 'Customer Updated', "Customer '$name' has been updated successfully", 'success');
                    echo '<div class="alert alert-success">Customer updated successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to update customer!</div>';
                }
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                
                $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
                if ($stmt->execute([$id])) {
                    addNotification($_SESSION['user_id'], 'Customer Deleted', 'Customer has been deleted successfully', 'info');
                    echo '<div class="alert alert-success">Customer deleted successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to delete customer!</div>';
                }
                break;
        }
    }
}

// Get customers with search and pagination
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

$where_clause = '';
$params = [];

if (!empty($search)) {
    $where_clause = "WHERE name LIKE ? OR phone LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$stmt = $conn->prepare("
    SELECT c.*, 
           COUNT(i.id) as total_invoices,
           COALESCE(SUM(i.total), 0) as total_spent,
           MAX(i.created_at) as last_purchase
    FROM customers c
    LEFT JOIN invoices i ON c.id = i.customer_id
    $where_clause
    GROUP BY c.id
    ORDER BY c.created_at DESC 
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$customers = $stmt->fetchAll();

// Get total count for pagination
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM customers $where_clause");
$stmt->execute($params);
$total_customers = $stmt->fetch()['total'];
$total_pages = ceil($total_customers / $limit);
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Customer Management</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                    <i class="fas fa-plus me-2"></i>Add Customer
                </button>
            </div>
            <div class="card-body">
                <!-- Search -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" class="d-flex">
                            <input type="text" class="form-control me-2" name="search" 
                                   placeholder="Search customers..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="text-muted">Total: <?php echo $total_customers; ?> customers</span>
                    </div>
                </div>

                <!-- Customers Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Total Invoices</th>
                                <th>Total Spent</th>
                                <th>Last Purchase</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($customers)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No customers found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($customers as $customer): ?>
                                    <tr>
                                        <td><?php echo $customer['id']; ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($customer['name']); ?></div>
                                        </td>
                                        <td>
                                            <?php if ($customer['phone']): ?>
                                                <div><i class="fas fa-phone me-1"></i><?php echo htmlspecialchars($customer['phone']); ?></div>
                                            <?php endif; ?>
                                            <?php if ($customer['email']): ?>
                                                <div><i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($customer['email']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($customer['address']): ?>
                                                <small><?php echo htmlspecialchars($customer['address']); ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $customer['total_invoices']; ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo formatCurrency($customer['total_spent']); ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($customer['last_purchase']): ?>
                                                <?php echo date('M j, Y', strtotime($customer['last_purchase'])); ?>
                                            <?php else: ?>
                                                <span class="text-muted">Never</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        onclick="editCustomer(<?php echo htmlspecialchars(json_encode($customer)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-info" 
                                                        onclick="viewCustomerHistory(<?php echo $customer['id']; ?>)">
                                                    <i class="fas fa-history"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteCustomer(<?php echo $customer['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Customers pagination">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Customer Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Customer Name *</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="edit_phone" name="phone">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_address" class="form-label">Address</label>
                        <textarea class="form-control" id="edit_address" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Customer History Modal -->
<div class="modal fade" id="customerHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Customer Purchase History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="customerHistoryContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script>
function editCustomer(customer) {
    document.getElementById("edit_id").value = customer.id;
    document.getElementById("edit_name").value = customer.name;
    document.getElementById("edit_phone").value = customer.phone || "";
    document.getElementById("edit_email").value = customer.email || "";
    document.getElementById("edit_address").value = customer.address || "";
    
    new bootstrap.Modal(document.getElementById("editCustomerModal")).show();
}

function viewCustomerHistory(customerId) {
    const modal = new bootstrap.Modal(document.getElementById("customerHistoryModal"));
    modal.show();
    
    // Load customer history
    fetch("ajax/get_customer_history.php?id=" + customerId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let html = `
                    <h6>Customer: ${data.customer.name}</h6>
                    <p class="text-muted">Total Invoices: ${data.customer.total_invoices} | Total Spent: ${formatCurrency(data.customer.total_spent)}</p>
                    <hr>
                `;
                
                if (data.invoices.length === 0) {
                    html += "<p class=\"text-muted text-center\">No purchase history</p>";
                } else {
                    html += `
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    data.invoices.forEach(invoice => {
                        html += `
                            <tr>
                                <td>${invoice.invoice_number}</td>
                                <td>${new Date(invoice.created_at).toLocaleDateString()}</td>
                                <td>${formatCurrency(invoice.total)}</td>
                                <td><span class="badge bg-${invoice.payment_method === "cash" ? "success" : "primary"}">${invoice.payment_method}</span></td>
                                <td><a href="invoice_details.php?id=${invoice.id}" class="btn btn-sm btn-outline-primary">View</a></td>
                            </tr>
                        `;
                    });
                    
                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;
                }
                
                document.getElementById("customerHistoryContent").innerHTML = html;
            } else {
                document.getElementById("customerHistoryContent").innerHTML = "<p class=\"text-danger\">Error loading customer history</p>";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            document.getElementById("customerHistoryContent").innerHTML = "<p class=\"text-danger\">Error loading customer history</p>";
        });
}

function deleteCustomer(id) {
    confirmAction("Are you sure you want to delete this customer?", function() {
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
