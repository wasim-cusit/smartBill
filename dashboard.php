<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';

// Get dashboard statistics
$db = new Database();
$conn = $db->getConnection();

// Today's sales
$stmt = $conn->prepare("
    SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as total 
    FROM invoices 
    WHERE DATE(created_at) = CURDATE()
");
$stmt->execute();
$today_sales = $stmt->fetch();

// Low stock products
$stmt = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM products 
    WHERE stock <= min_stock
");
$stmt->execute();
$low_stock = $stmt->fetch();

// Total products
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM products");
$stmt->execute();
$total_products = $stmt->fetch();

// Total customers
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM customers");
$stmt->execute();
$total_customers = $stmt->fetch();

// Today's revenue
$today_revenue = $today_sales['total'];

// Recent sales
$stmt = $conn->prepare("
    SELECT i.*, c.name as customer_name, u.full_name as user_name
    FROM invoices i
    LEFT JOIN customers c ON i.customer_id = c.id
    LEFT JOIN users u ON i.user_id = u.id
    ORDER BY i.created_at DESC
    LIMIT 5
");
$stmt->execute();
$recent_sales = $stmt->fetchAll();

// Low stock products
$stmt = $conn->prepare("
    SELECT * FROM products 
    WHERE stock <= min_stock 
    ORDER BY stock ASC 
    LIMIT 5
");
$stmt->execute();
$low_stock_products = $stmt->fetchAll();

// Sales chart data (last 7 days)
$stmt = $conn->prepare("
    SELECT DATE(created_at) as date, COUNT(*) as count, SUM(total) as total
    FROM invoices 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");
$stmt->execute();
$chart_data = $stmt->fetchAll();

// Prepare chart data
$chart_labels = [];
$chart_sales = [];
$chart_revenue = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('M j', strtotime($date));
    
    $found = false;
    foreach ($chart_data as $data) {
        if ($data['date'] == $date) {
            $chart_sales[] = $data['count'];
            $chart_revenue[] = $data['total'];
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $chart_sales[] = 0;
        $chart_revenue[] = 0;
    }
}
?>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Today's Sales
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $today_sales['count']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Today's Revenue
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo formatCurrency($today_revenue); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Low Stock Items
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $low_stock['count']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Products
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $total_products['count']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sales Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Sales Overview (Last 7 Days)</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Sales -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Recent Sales</h6>
            </div>
            <div class="card-body">
                <?php if (empty($recent_sales)): ?>
                    <p class="text-muted">No recent sales</p>
                <?php else: ?>
                    <?php foreach ($recent_sales as $sale): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-receipt text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold"><?php echo htmlspecialchars($sale['invoice_number']); ?></div>
                                <div class="text-muted small">
                                    <?php echo htmlspecialchars($sale['customer_name'] ?: 'Walk-in Customer'); ?> • 
                                    <?php echo date('M j, Y g:i A', strtotime($sale['created_at'])); ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success"><?php echo formatCurrency($sale['total']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Low Stock Alert -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-warning">Low Stock Alert</h6>
            </div>
            <div class="card-body">
                <?php if (empty($low_stock_products)): ?>
                    <div class="text-success">
                        <i class="fas fa-check-circle me-2"></i>All products are well stocked!
                    </div>
                <?php else: ?>
                    <?php foreach ($low_stock_products as $product): ?>
                        <div class="d-flex align-items-center mb-2">
                            <div class="flex-grow-1">
                                <div class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="text-muted small">Stock: <?php echo $product['stock']; ?> / Min: <?php echo $product['min_stock']; ?></div>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (hasPermission('invoices')): ?>
                    <div class="col-6 mb-3">
                        <a href="invoice.php" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>New Invoice
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (hasPermission('products')): ?>
                    <div class="col-6 mb-3">
                        <a href="products.php" class="btn btn-success w-100">
                            <i class="fas fa-box me-2"></i>Add Product
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (hasPermission('customers')): ?>
                    <div class="col-6 mb-3">
                        <a href="customers.php" class="btn btn-info w-100">
                            <i class="fas fa-users me-2"></i>Add Customer
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (hasPermission('reports')): ?>
                    <div class="col-6 mb-3">
                        <a href="reports.php" class="btn btn-warning w-100">
                            <i class="fas fa-chart-bar me-2"></i>View Reports
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$additional_scripts = '
<script>
// Sales Chart
const ctx = document.getElementById("salesChart").getContext("2d");
const salesChart = new Chart(ctx, {
    type: "line",
    data: {
        labels: ' . json_encode($chart_labels) . ',
        datasets: [{
            label: "Sales Count",
            data: ' . json_encode($chart_sales) . ',
            borderColor: "rgb(75, 192, 192)",
            backgroundColor: "rgba(75, 192, 192, 0.2)",
            tension: 0.1
        }, {
            label: "Revenue ($)",
            data: ' . json_encode($chart_revenue) . ',
            borderColor: "rgb(255, 99, 132)",
            backgroundColor: "rgba(255, 99, 132, 0.2)",
            tension: 0.1,
            yAxisID: "y1"
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: "index",
            intersect: false,
        },
        scales: {
            y: {
                type: "linear",
                display: true,
                position: "left",
            },
            y1: {
                type: "linear",
                display: true,
                position: "right",
                grid: {
                    drawOnChartArea: false,
                },
            }
        }
    }
});
</script>';

require_once 'includes/footer.php';
?>
