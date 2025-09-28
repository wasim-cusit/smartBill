<?php
$page_title = 'Products Management';
require_once 'includes/header.php';

if (!hasPermission('products')) {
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
                $description = sanitize($_POST['description']);
                $cost_price = floatval($_POST['cost_price']);
                $sale_price = floatval($_POST['sale_price']);
                $stock = intval($_POST['stock']);
                $min_stock = intval($_POST['min_stock']);
                $category = sanitize($_POST['category']);
                $barcode = sanitize($_POST['barcode']);
                
                // Generate QR code if not provided
                if (empty($barcode)) {
                    $barcode = 'SB' . time() . rand(1000, 9999);
                }
                
                $stmt = $conn->prepare("
                    INSERT INTO products (name, description, cost_price, sale_price, stock, min_stock, category, barcode) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                if ($stmt->execute([$name, $description, $cost_price, $sale_price, $stock, $min_stock, $category, $barcode])) {
                    addNotification($_SESSION['user_id'], 'Product Added', "Product '$name' has been added successfully", 'success');
                    echo '<div class="alert alert-success">Product added successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to add product!</div>';
                }
                break;
                
            case 'edit':
                $id = intval($_POST['id']);
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $cost_price = floatval($_POST['cost_price']);
                $sale_price = floatval($_POST['sale_price']);
                $stock = intval($_POST['stock']);
                $min_stock = intval($_POST['min_stock']);
                $category = sanitize($_POST['category']);
                $barcode = sanitize($_POST['barcode']);
                
                $stmt = $conn->prepare("
                    UPDATE products 
                    SET name = ?, description = ?, cost_price = ?, sale_price = ?, stock = ?, min_stock = ?, category = ?, barcode = ?
                    WHERE id = ?
                ");
                
                if ($stmt->execute([$name, $description, $cost_price, $sale_price, $stock, $min_stock, $category, $barcode, $id])) {
                    addNotification($_SESSION['user_id'], 'Product Updated', "Product '$name' has been updated successfully", 'success');
                    echo '<div class="alert alert-success">Product updated successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to update product!</div>';
                }
                break;
                
            case 'delete':
                $id = intval($_POST['id']);
                
                $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
                if ($stmt->execute([$id])) {
                    addNotification($_SESSION['user_id'], 'Product Deleted', 'Product has been deleted successfully', 'info');
                    echo '<div class="alert alert-success">Product deleted successfully!</div>';
                } else {
                    echo '<div class="alert alert-danger">Failed to delete product!</div>';
                }
                break;
        }
    }
}

// Get products with search and pagination
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$where_clause = '';
$params = [];

if (!empty($search)) {
    $where_clause = "WHERE name LIKE ? OR category LIKE ? OR barcode LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$stmt = $conn->prepare("
    SELECT * FROM products 
    $where_clause 
    ORDER BY created_at DESC 
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get total count for pagination
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM products $where_clause");
$stmt->execute($params);
$total_products = $stmt->fetch()['total'];
$total_pages = ceil($total_products / $limit);
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Products Management</h6>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus me-2"></i>Add Product
                </button>
            </div>
            <div class="card-body">
                <!-- Search and Filter -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" class="d-flex">
                            <input type="text" class="form-control me-2" name="search" 
                                   placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="text-muted">Total: <?php echo $total_products; ?> products</span>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Cost Price</th>
                                <th>Sale Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No products found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?php echo $product['id']; ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($product['description']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                                        <td><?php echo formatCurrency($product['cost_price']); ?></td>
                                        <td><?php echo formatCurrency($product['sale_price']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $product['stock'] <= $product['min_stock'] ? 'danger' : 'success'; ?>">
                                                <?php echo $product['stock']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($product['stock'] <= $product['min_stock']): ?>
                                                <span class="badge bg-warning">Low Stock</span>
                                            <?php elseif ($product['stock'] == 0): ?>
                                                <span class="badge bg-danger">Out of Stock</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">In Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        onclick="editProduct(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-info" 
                                                        onclick="viewProduct(<?php echo $product['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success" 
                                                        onclick="generateQR(<?php echo $product['id']; ?>)">
                                                    <i class="fas fa-qrcode"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteProduct(<?php echo $product['id']; ?>)">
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
                    <nav aria-label="Products pagination">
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

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cost_price" class="form-label">Cost Price *</label>
                            <input type="number" step="0.01" class="form-control" id="cost_price" name="cost_price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="sale_price" class="form-label">Sale Price *</label>
                            <input type="number" step="0.01" class="form-control" id="sale_price" name="sale_price" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" id="stock" name="stock" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="min_stock" class="form-label">Minimum Stock</label>
                            <input type="number" class="form-control" id="min_stock" name="min_stock" value="5">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="barcode" class="form-label">Barcode/QR Code</label>
                        <input type="text" class="form-control" id="barcode" name="barcode" 
                               placeholder="Leave empty to auto-generate">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="edit_category" name="category">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_cost_price" class="form-label">Cost Price *</label>
                            <input type="number" step="0.01" class="form-control" id="edit_cost_price" name="cost_price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_sale_price" class="form-label">Sale Price *</label>
                            <input type="number" step="0.01" class="form-control" id="edit_sale_price" name="sale_price" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_stock" class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" id="edit_stock" name="stock" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_min_stock" class="form-label">Minimum Stock</label>
                            <input type="number" class="form-control" id="edit_min_stock" name="min_stock">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_barcode" class="form-label">Barcode/QR Code</label>
                        <input type="text" class="form-control" id="edit_barcode" name="barcode">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrCodeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeContainer"></div>
                <p class="mt-3">
                    <button class="btn btn-primary" onclick="printQR()">
                        <i class="fas fa-print me-2"></i>Print QR Code
                    </button>
                    <button class="btn btn-success" onclick="downloadQR()">
                        <i class="fas fa-download me-2"></i>Download
                    </button>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
function editProduct(product) {
    document.getElementById("edit_id").value = product.id;
    document.getElementById("edit_name").value = product.name;
    document.getElementById("edit_category").value = product.category;
    document.getElementById("edit_description").value = product.description;
    document.getElementById("edit_cost_price").value = product.cost_price;
    document.getElementById("edit_sale_price").value = product.sale_price;
    document.getElementById("edit_stock").value = product.stock;
    document.getElementById("edit_min_stock").value = product.min_stock;
    document.getElementById("edit_barcode").value = product.barcode;
    
    new bootstrap.Modal(document.getElementById("editProductModal")).show();
}

function viewProduct(id) {
    // Implement view product functionality
    Swal.fire("View Product", "Product details for ID: " + id, "info");
}

function generateQR(id) {
    fetch("ajax/get_product.php?id=" + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById("qrCodeContainer");
                container.innerHTML = "";
                
                QRCode.toCanvas(container, data.product.barcode, {
                    width: 200,
                    height: 200,
                    margin: 2
                }, function (error) {
                    if (error) {
                        console.error(error);
                        container.innerHTML = "<p class=\"text-danger\">Error generating QR code</p>";
                    }
                });
                
                new bootstrap.Modal(document.getElementById("qrCodeModal")).show();
            }
        });
}

function deleteProduct(id) {
    confirmAction("Are you sure you want to delete this product?", function() {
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

function printQR() {
    window.print();
}

function downloadQR() {
    const canvas = document.querySelector("#qrCodeContainer canvas");
    if (canvas) {
        const link = document.createElement("a");
        link.download = "qr-code.png";
        link.href = canvas.toDataURL();
        link.click();
    }
}
</script>';

require_once 'includes/footer.php';
?>
