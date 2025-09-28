<?php
$page_title = 'Invoice Details';
require_once 'includes/header.php';

if (!hasPermission('invoices')) {
    echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
    require_once 'includes/footer.php';
    exit;
}

$invoice_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$invoice_id) {
    redirect('sales_history.php');
}

$db = new Database();
$conn = $db->getConnection();

// Get invoice details
$stmt = $conn->prepare("
    SELECT i.*, c.name as customer_name, c.phone as customer_phone, c.email as customer_email,
           u.full_name as user_name
    FROM invoices i
    LEFT JOIN customers c ON i.customer_id = c.id
    LEFT JOIN users u ON i.user_id = u.id
    WHERE i.id = ?
");
$stmt->execute([$invoice_id]);
$invoice = $stmt->fetch();

if (!$invoice) {
    echo '<div class="alert alert-danger">Invoice not found!</div>';
    require_once 'includes/footer.php';
    exit;
}

// Get invoice items
$stmt = $conn->prepare("
    SELECT ii.*, p.name as product_name, p.barcode
    FROM invoice_items ii
    JOIN products p ON ii.product_id = p.id
    WHERE ii.invoice_id = ?
    ORDER BY ii.id
");
$stmt->execute([$invoice_id]);
$items = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Invoice #<?php echo htmlspecialchars($invoice['invoice_number']); ?></h6>
                <div>
                    <button class="btn btn-primary" onclick="printInvoice()">
                        <i class="fas fa-print me-2"></i>Print
                    </button>
                    <button class="btn btn-success" onclick="exportPDF()">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </button>
                    <a href="sales_history.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Sales
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Invoice Header -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4><?php echo getSetting('company_name', 'SmartBill POS'); ?></h4>
                        <p class="text-muted">
                            <?php echo getSetting('company_address', '123 Business St, City'); ?><br>
                            Phone: <?php echo getSetting('company_phone', '+1-234-567-8900'); ?><br>
                            Email: <?php echo getSetting('company_email', 'info@smartbill.com'); ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h5>Invoice Details</h5>
                        <p class="mb-1"><strong>Invoice #:</strong> <?php echo htmlspecialchars($invoice['invoice_number']); ?></p>
                        <p class="mb-1"><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($invoice['created_at'])); ?></p>
                        <p class="mb-1"><strong>Cashier:</strong> <?php echo htmlspecialchars($invoice['user_name']); ?></p>
                        <p class="mb-1"><strong>Payment:</strong> <?php echo ucfirst($invoice['payment_method']); ?></p>
                    </div>
                </div>

                <!-- Customer Information -->
                <?php if ($invoice['customer_name']): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h6>Bill To:</h6>
                        <p class="mb-1"><strong><?php echo htmlspecialchars($invoice['customer_name']); ?></strong></p>
                        <?php if ($invoice['customer_phone']): ?>
                            <p class="mb-1">Phone: <?php echo htmlspecialchars($invoice['customer_phone']); ?></p>
                        <?php endif; ?>
                        <?php if ($invoice['customer_email']): ?>
                            <p class="mb-1">Email: <?php echo htmlspecialchars($invoice['customer_email']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Invoice Items -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Barcode</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $index => $item): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['barcode']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo formatCurrency($item['unit_price']); ?></td>
                                    <td><?php echo formatCurrency($item['total_price']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end"><strong>Subtotal:</strong></td>
                                <td><strong><?php echo formatCurrency($invoice['subtotal']); ?></strong></td>
                            </tr>
                            <?php if ($invoice['discount'] > 0): ?>
                                <tr>
                                    <td colspan="5" class="text-end"><strong>Discount:</strong></td>
                                    <td><strong>-<?php echo formatCurrency($invoice['discount']); ?></strong></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="5" class="text-end"><strong>Tax:</strong></td>
                                <td><strong><?php echo formatCurrency($invoice['tax']); ?></strong></td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="5" class="text-end"><strong>Total:</strong></td>
                                <td><strong><?php echo formatCurrency($invoice['total']); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Payment Information -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>Payment Information</h6>
                        <p class="mb-1"><strong>Method:</strong> <?php echo ucfirst($invoice['payment_method']); ?></p>
                        <p class="mb-1"><strong>Status:</strong> 
                            <span class="badge bg-success"><?php echo ucfirst($invoice['status']); ?></span>
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Thank you for your business!</h6>
                        <p class="text-muted small">Generated on <?php echo date('M j, Y \a\t g:i A'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script>
function printInvoice() {
    window.print();
}

function exportPDF() {
    // Simple PDF generation using browser print
    const printWindow = window.open("", "_blank");
    const content = document.querySelector(".card-body").innerHTML;
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Invoice <?php echo $invoice["invoice_number"]; ?></title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .table { width: 100%; border-collapse: collapse; }
                .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .table th { background-color: #f2f2f2; }
                .text-end { text-align: right; }
                .fw-bold { font-weight: bold; }
            </style>
        </head>
        <body>
            ${content}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
}
</script>';

require_once 'includes/footer.php';
?>
