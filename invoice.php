<?php
$page_title = 'New Invoice';
require_once 'includes/header.php';

if (!hasPermission('invoices')) {
    echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
    require_once 'includes/footer.php';
    exit;
}

$db = new Database();
$conn = $db->getConnection();

// Handle invoice creation
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'create_invoice') {
    $customer_id = !empty($_POST['customer_id']) ? intval($_POST['customer_id']) : null;
    $discount = floatval($_POST['discount']);
    $tax_rate = floatval(getSetting('tax_rate', 10));
    $payment_method = sanitize($_POST['payment_method']);
    $items = json_decode($_POST['items'], true);
    
    if (empty($items)) {
        echo '<div class="alert alert-danger">No items in cart!</div>';
    } else {
        try {
            $conn->beginTransaction();
            
            // Calculate totals
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['total'];
            }
            
            $tax = ($subtotal - $discount) * ($tax_rate / 100);
            $total = $subtotal - $discount + $tax;
            
            // Create invoice
            $invoice_number = generateInvoiceNumber();
            $stmt = $conn->prepare("
                INSERT INTO invoices (invoice_number, customer_id, user_id, subtotal, discount, tax, total, payment_method) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$invoice_number, $customer_id, $_SESSION['user_id'], $subtotal, $discount, $tax, $total, $payment_method]);
            $invoice_id = $conn->lastInsertId();
            
            // Add invoice items and update stock
            foreach ($items as $item) {
                $stmt = $conn->prepare("
                    INSERT INTO invoice_items (invoice_id, product_id, quantity, unit_price, total_price) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$invoice_id, $item['id'], $item['quantity'], $item['price'], $item['total']]);
                
                // Update stock
                $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['id']]);
            }
            
            $conn->commit();
            
            addNotification($_SESSION['user_id'], 'Invoice Created', "Invoice $invoice_number created successfully", 'success');
            
            // Redirect to invoice details
            redirect("invoice_details.php?id=$invoice_id");
            
        } catch (Exception $e) {
            $conn->rollback();
            echo '<div class="alert alert-danger">Error creating invoice: ' . $e->getMessage() . '</div>';
        }
    }
}

// Get customers for dropdown
$stmt = $conn->prepare("SELECT id, name, phone FROM customers ORDER BY name");
$stmt->execute();
$customers = $stmt->fetchAll();

// Get products for search
$stmt = $conn->prepare("SELECT id, name, sale_price, stock, barcode FROM products WHERE stock > 0 ORDER BY name");
$stmt->execute();
$products = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-lg-8">
        <!-- Invoice Header -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Create New Invoice</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="customer_select" class="form-label">Customer</label>
                        <select class="form-select" id="customer_select">
                            <option value="">Walk-in Customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo $customer['id']; ?>">
                                    <?php echo htmlspecialchars($customer['name'] . ' (' . $customer['phone'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-select" id="payment_method">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="mobile">Mobile Payment</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Search and Scanner -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add Products</h6>
            </div>
            <div class="card-body">
                <!-- QR Scanner -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button class="btn btn-primary w-100" onclick="toggleQRScanner()">
                            <i class="fas fa-qrcode me-2"></i>
                            <span id="scannerText">Start QR Scanner</span>
                        </button>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" id="barcodeInput" placeholder="Enter barcode manually">
                            <button class="btn btn-outline-secondary" onclick="searchByBarcode()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- QR Scanner Video -->
                <div id="qrScanner" class="text-center mb-3" style="display: none;">
                    <video id="qr-video" width="300" height="200" style="border: 1px solid #ddd; border-radius: 8px;"></video>
                    <div class="mt-2">
                        <button class="btn btn-danger btn-sm" onclick="stopQRScanner()">
                            <i class="fas fa-stop me-1"></i>Stop Scanner
                        </button>
                    </div>
                </div>

                <!-- Product Search -->
                <div class="mb-3">
                    <input type="text" class="form-control" id="productSearch" placeholder="Search products by name...">
                </div>

                <!-- Product List -->
                <div id="productList" class="row">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card product-card" data-product-id="<?php echo $product['id']; ?>" 
                                 data-name="<?php echo htmlspecialchars($product['name']); ?>" 
                                 data-price="<?php echo $product['sale_price']; ?>" 
                                 data-stock="<?php echo $product['stock']; ?>"
                                 data-barcode="<?php echo htmlspecialchars($product['barcode']); ?>">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                                    <p class="card-text">
                                        <strong><?php echo formatCurrency($product['sale_price']); ?></strong><br>
                                        <small class="text-muted">Stock: <?php echo $product['stock']; ?></small>
                                    </p>
                                    <button class="btn btn-primary btn-sm w-100" onclick="addToCart(<?php echo $product['id']; ?>)">
                                        <i class="fas fa-plus me-1"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Shopping Cart -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Shopping Cart</h6>
            </div>
            <div class="card-body">
                <div id="cartItems">
                    <p class="text-muted text-center">No items in cart</p>
                </div>
                
                <div id="cartSummary" style="display: none;">
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Discount:</span>
                        <span id="discount">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tax (<?php echo getSetting('tax_rate', 10); ?>%):</span>
                        <span id="tax">$0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Discount and Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Invoice Options</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="discount_amount" class="form-label">Discount Amount</label>
                    <input type="number" step="0.01" class="form-control" id="discount_amount" value="0" onchange="updateCart()">
                </div>
                
                <button class="btn btn-success w-100 mb-2" onclick="createInvoice()" id="createInvoiceBtn" disabled>
                    <i class="fas fa-check me-2"></i>Create Invoice
                </button>
                
                <button class="btn btn-warning w-100" onclick="clearCart()">
                    <i class="fas fa-trash me-2"></i>Clear Cart
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script>
let cart = [];
let scannerActive = false;

// Product search
document.getElementById("productSearch").addEventListener("input", function() {
    const searchTerm = this.value.toLowerCase();
    const productCards = document.querySelectorAll(".product-card");
    
    productCards.forEach(card => {
        const productName = card.dataset.name.toLowerCase();
        if (productName.includes(searchTerm)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});

// Add to cart
function addToCart(productId) {
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    const name = productCard.dataset.name;
    const price = parseFloat(productCard.dataset.price);
    const stock = parseInt(productCard.dataset.stock);
    
    // Check if product already in cart
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        if (existingItem.quantity >= stock) {
            showError("Insufficient stock!");
            return;
        }
        existingItem.quantity++;
        existingItem.total = existingItem.quantity * existingItem.price;
    } else {
        cart.push({
            id: productId,
            name: name,
            price: price,
            quantity: 1,
            total: price
        });
    }
    
    updateCartDisplay();
    showSuccess("Product added to cart!");
}

// Remove from cart
function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCartDisplay();
}

// Update quantity
function updateQuantity(productId, quantity) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        if (quantity <= 0) {
            removeFromCart(productId);
        } else {
            item.quantity = quantity;
            item.total = item.quantity * item.price;
            updateCartDisplay();
        }
    }
}

// Update cart display
function updateCart() {
    updateCartDisplay();
}

function updateCartDisplay() {
    const cartItems = document.getElementById("cartItems");
    const cartSummary = document.getElementById("cartSummary");
    const createBtn = document.getElementById("createInvoiceBtn");
    
    if (cart.length === 0) {
        cartItems.innerHTML = "<p class=\"text-muted text-center\">No items in cart</p>";
        cartSummary.style.display = "none";
        createBtn.disabled = true;
        return;
    }
    
    // Display cart items
    let html = "";
    cart.forEach(item => {
        html += `
            <div class="d-flex align-items-center mb-2">
                <div class="flex-grow-1">
                    <div class="fw-bold">${item.name}</div>
                    <div class="text-muted small">${formatCurrency(item.price)} each</div>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                    <span class="mx-2">${item.quantity}</span>
                    <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                    <button class="btn btn-sm btn-outline-danger ms-2" onclick="removeFromCart(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    cartItems.innerHTML = html;
    
    // Calculate totals
    const subtotal = cart.reduce((sum, item) => sum + item.total, 0);
    const discount = parseFloat(document.getElementById("discount_amount").value) || 0;
    const taxRate = <?php echo getSetting("tax_rate", 10); ?> / 100;
    const tax = (subtotal - discount) * taxRate;
    const total = subtotal - discount + tax;
    
    document.getElementById("subtotal").textContent = formatCurrency(subtotal);
    document.getElementById("discount").textContent = formatCurrency(discount);
    document.getElementById("tax").textContent = formatCurrency(tax);
    document.getElementById("total").textContent = formatCurrency(total);
    
    cartSummary.style.display = "block";
    createBtn.disabled = false;
}

// Clear cart
function clearCart() {
    confirmAction("Are you sure you want to clear the cart?", function() {
        cart = [];
        updateCartDisplay();
        showSuccess("Cart cleared!");
    });
}

// Create invoice
function createInvoice() {
    if (cart.length === 0) {
        showError("Cart is empty!");
        return;
    }
    
    const customerId = document.getElementById("customer_select").value;
    const paymentMethod = document.getElementById("payment_method").value;
    const discount = document.getElementById("discount_amount").value;
    
    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `
        <input type="hidden" name="action" value="create_invoice">
        <input type="hidden" name="customer_id" value="${customerId}">
        <input type="hidden" name="discount" value="${discount}">
        <input type="hidden" name="payment_method" value="${paymentMethod}">
        <input type="hidden" name="items" value="${JSON.stringify(cart)}">
    `;
    document.body.appendChild(form);
    form.submit();
}

// QR Scanner functions
function toggleQRScanner() {
    if (scannerActive) {
        stopQRScanner();
    } else {
        startQRScanner();
    }
}

function startQRScanner() {
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
            .then(function(stream) {
                const video = document.getElementById("qr-video");
                video.srcObject = stream;
                video.play();
                
                document.getElementById("qrScanner").style.display = "block";
                document.getElementById("scannerText").textContent = "Stop QR Scanner";
                scannerActive = true;
                
                // Start QR code detection
                startQRDetection();
            })
            .catch(function(err) {
                console.error("Error accessing camera:", err);
                showError("Could not access camera for QR scanning");
            });
    } else {
        showError("Camera not supported on this device");
    }
}

function stopQRScanner() {
    const video = document.getElementById("qr-video");
    if (video && video.srcObject) {
        const tracks = video.srcObject.getTracks();
        tracks.forEach(track => track.stop());
        video.srcObject = null;
    }
    
    document.getElementById("qrScanner").style.display = "none";
    document.getElementById("scannerText").textContent = "Start QR Scanner";
    scannerActive = false;
}

function startQRDetection() {
    // Simple barcode detection using Quagga
    if (typeof Quagga !== "undefined") {
        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: document.querySelector("#qr-video"),
                constraints: {
                    width: 300,
                    height: 200,
                    facingMode: "environment"
                }
            },
            decoder: {
                readers: ["code_128_reader", "ean_reader", "ean_8_reader", "code_39_reader", "code_39_vin_reader", "codabar_reader", "upc_reader", "upc_e_reader", "i2of5_reader"]
            }
        }, function(err) {
            if (err) {
                console.error("Quagga initialization error:", err);
                return;
            }
            Quagga.start();
        });
        
        Quagga.onDetected(function(data) {
            const barcode = data.codeResult.code;
            searchByBarcode(barcode);
            stopQRScanner();
        });
    }
}

// Search by barcode
function searchByBarcode(barcode = null) {
    if (!barcode) {
        barcode = document.getElementById("barcodeInput").value;
    }
    
    if (!barcode) {
        showError("Please enter a barcode");
        return;
    }
    
    // Find product by barcode
    const productCards = document.querySelectorAll(".product-card");
    let found = false;
    
    productCards.forEach(card => {
        if (card.dataset.barcode === barcode) {
            const productId = parseInt(card.dataset.productId);
            addToCart(productId);
            found = true;
        }
    });
    
    if (!found) {
        showError("Product not found with barcode: " + barcode);
    }
    
    document.getElementById("barcodeInput").value = "";
}

// Barcode input enter key
document.getElementById("barcodeInput").addEventListener("keypress", function(e) {
    if (e.key === "Enter") {
        searchByBarcode();
    }
});
</script>';

require_once 'includes/footer.php';
?>
