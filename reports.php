<?php
$page_title = 'Revenue Reports';
require_once 'includes/header.php';

if (!hasPermission('reports')) {
    echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
    require_once 'includes/footer.php';
    exit;
}

$db = new Database();
$conn = $db->getConnection();

// Handle date filters
$date_from = isset($_GET['date_from']) ? sanitize($_GET['date_from']) : date('Y-m-01'); // First day of current month
$date_to = isset($_GET['date_to']) ? sanitize($_GET['date_to']) : date('Y-m-d'); // Today
$period = isset($_GET['period']) ? sanitize($_GET['period']) : 'monthly';

// Get revenue data based on period
$revenue_data = [];
$chart_labels = [];
$chart_revenue = [];
$chart_sales = [];

switch ($period) {
    case 'daily':
        // Last 30 days
        $stmt = $conn->prepare("
            SELECT DATE(created_at) as date, 
                   COUNT(*) as sales_count, 
                   SUM(total) as revenue,
                   SUM(subtotal) as subtotal,
                   SUM(discount) as discount,
                   SUM(tax) as tax
            FROM invoices 
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        $stmt->execute([$date_from, $date_to]);
        $revenue_data = $stmt->fetchAll();
        
        // Fill missing dates
        $start_date = new DateTime($date_from);
        $end_date = new DateTime($date_to);
        $interval = new DateInterval('P1D');
        $periods = new DatePeriod($start_date, $interval, $end_date->add($interval));
        
        foreach ($periods as $date) {
            $date_str = $date->format('Y-m-d');
            $chart_labels[] = $date->format('M j');
            
            $found = false;
            foreach ($revenue_data as $data) {
                if ($data['date'] == $date_str) {
                    $chart_revenue[] = floatval($data['revenue']);
                    $chart_sales[] = intval($data['sales_count']);
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $chart_revenue[] = 0;
                $chart_sales[] = 0;
            }
        }
        break;
        
    case 'weekly':
        // Last 12 weeks
        $stmt = $conn->prepare("
            SELECT YEAR(created_at) as year, WEEK(created_at) as week,
                   COUNT(*) as sales_count, 
                   SUM(total) as revenue,
                   SUM(subtotal) as subtotal,
                   SUM(discount) as discount,
                   SUM(tax) as tax
            FROM invoices 
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY YEAR(created_at), WEEK(created_at)
            ORDER BY year ASC, week ASC
        ");
        $stmt->execute([$date_from, $date_to]);
        $revenue_data = $stmt->fetchAll();
        
        foreach ($revenue_data as $data) {
            $chart_labels[] = "Week " . $data['week'];
            $chart_revenue[] = floatval($data['revenue']);
            $chart_sales[] = intval($data['sales_count']);
        }
        break;
        
    case 'monthly':
        // Last 12 months
        $stmt = $conn->prepare("
            SELECT YEAR(created_at) as year, MONTH(created_at) as month,
                   COUNT(*) as sales_count, 
                   SUM(total) as revenue,
                   SUM(subtotal) as subtotal,
                   SUM(discount) as discount,
                   SUM(tax) as tax
            FROM invoices 
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY year ASC, month ASC
        ");
        $stmt->execute([$date_from, $date_to]);
        $revenue_data = $stmt->fetchAll();
        
        foreach ($revenue_data as $data) {
            $chart_labels[] = date('M Y', mktime(0, 0, 0, $data['month'], 1, $data['year']));
            $chart_revenue[] = floatval($data['revenue']);
            $chart_sales[] = intval($data['sales_count']);
        }
        break;
        
    case 'yearly':
        // Last 5 years
        $stmt = $conn->prepare("
            SELECT YEAR(created_at) as year,
                   COUNT(*) as sales_count, 
                   SUM(total) as revenue,
                   SUM(subtotal) as subtotal,
                   SUM(discount) as discount,
                   SUM(tax) as tax
            FROM invoices 
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY YEAR(created_at)
            ORDER BY year ASC
        ");
        $stmt->execute([$date_from, $date_to]);
        $revenue_data = $stmt->fetchAll();
        
        foreach ($revenue_data as $data) {
            $chart_labels[] = $data['year'];
            $chart_revenue[] = floatval($data['revenue']);
            $chart_sales[] = intval($data['sales_count']);
        }
        break;
}

// Calculate totals
$total_revenue = array_sum($chart_revenue);
$total_sales = array_sum($chart_sales);
$total_subtotal = array_sum(array_column($revenue_data, 'subtotal'));
$total_discount = array_sum(array_column($revenue_data, 'discount'));
$total_tax = array_sum(array_column($revenue_data, 'tax'));

// Get top products
$stmt = $conn->prepare("
    SELECT p.name, SUM(ii.quantity) as total_quantity, SUM(ii.total_price) as total_revenue
    FROM invoice_items ii
    JOIN products p ON ii.product_id = p.id
    JOIN invoices i ON ii.invoice_id = i.id
    WHERE DATE(i.created_at) BETWEEN ? AND ?
    GROUP BY p.id, p.name
    ORDER BY total_revenue DESC
    LIMIT 10
");
$stmt->execute([$date_from, $date_to]);
$top_products = $stmt->fetchAll();

// Get payment method breakdown
$stmt = $conn->prepare("
    SELECT payment_method, COUNT(*) as count, SUM(total) as total
    FROM invoices 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY payment_method
");
$stmt->execute([$date_from, $date_to]);
$payment_methods = $stmt->fetchAll();

// Get customer statistics
$stmt = $conn->prepare("
    SELECT 
        COUNT(DISTINCT customer_id) as unique_customers,
        COUNT(*) as total_invoices,
        AVG(total) as average_order_value
    FROM invoices 
    WHERE DATE(created_at) BETWEEN ? AND ?
    AND customer_id IS NOT NULL
");
$stmt->execute([$date_from, $date_to]);
$customer_stats = $stmt->fetch();
?>

<div class="row">
    <!-- Summary Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Revenue
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo formatCurrency($total_revenue); ?>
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
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Sales
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $total_sales; ?>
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
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Average Order
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $total_sales > 0 ? formatCurrency($total_revenue / $total_sales) : '$0.00'; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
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
                            Unique Customers
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $customer_stats['unique_customers']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Report Filters</h6>
            </div>
            <div class="card-body">
                <form method="GET" class="row">
                    <div class="col-md-3 mb-3">
                        <label for="period" class="form-label">Period</label>
                        <select class="form-select" id="period" name="period" onchange="updateDateInputs()">
                            <option value="daily" <?php echo $period == 'daily' ? 'selected' : ''; ?>>Daily</option>
                            <option value="weekly" <?php echo $period == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                            <option value="monthly" <?php echo $period == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                            <option value="yearly" <?php echo $period == 'yearly' ? 'selected' : ''; ?>>Yearly</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="date_from" class="form-label">From Date</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="date_to" class="form-label">To Date</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Generate Report
                            </button>
                            <button type="button" class="btn btn-success" onclick="exportReport()">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Revenue Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Revenue Trend</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Payment Methods</h6>
            </div>
            <div class="card-body">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Products -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
            </div>
            <div class="card-body">
                <?php if (empty($top_products)): ?>
                    <p class="text-muted">No sales data for selected period</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_products as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><?php echo $product['total_quantity']; ?></td>
                                        <td><?php echo formatCurrency($product['total_revenue']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Revenue Breakdown -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Revenue Breakdown</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="text-center">
                            <div class="h4 text-primary"><?php echo formatCurrency($total_subtotal); ?></div>
                            <div class="text-muted">Subtotal</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="text-center">
                            <div class="h4 text-warning"><?php echo formatCurrency($total_discount); ?></div>
                            <div class="text-muted">Discounts</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="text-center">
                            <div class="h4 text-info"><?php echo formatCurrency($total_tax); ?></div>
                            <div class="text-muted">Tax</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="text-center">
                            <div class="h4 text-success"><?php echo formatCurrency($total_revenue); ?></div>
                            <div class="text-muted">Total Revenue</div>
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
// Revenue Chart
const revenueCtx = document.getElementById("revenueChart").getContext("2d");
const revenueChart = new Chart(revenueCtx, {
    type: "line",
    data: {
        labels: ' . json_encode($chart_labels) . ',
        datasets: [{
            label: "Revenue ($)",
            data: ' . json_encode($chart_revenue) . ',
            borderColor: "rgb(75, 192, 192)",
            backgroundColor: "rgba(75, 192, 192, 0.2)",
            tension: 0.1
        }, {
            label: "Sales Count",
            data: ' . json_encode($chart_sales) . ',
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

// Payment Methods Chart
const paymentCtx = document.getElementById("paymentChart").getContext("2d");
const paymentChart = new Chart(paymentCtx, {
    type: "doughnut",
    data: {
        labels: ' . json_encode(array_column($payment_methods, 'payment_method')) . ',
        datasets: [{
            data: ' . json_encode(array_column($payment_methods, 'total')) . ',
            backgroundColor: [
                "rgb(75, 192, 192)",
                "rgb(255, 99, 132)",
                "rgb(255, 205, 86)",
                "rgb(54, 162, 235)"
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: "bottom"
            }
        }
    }
});

function updateDateInputs() {
    const period = document.getElementById("period").value;
    const today = new Date();
    const dateTo = document.getElementById("date_to");
    const dateFrom = document.getElementById("date_from");
    
    // Set default date range based on period
    switch(period) {
        case "daily":
            dateFrom.value = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000).toISOString().split("T")[0];
            break;
        case "weekly":
            dateFrom.value = new Date(today.getTime() - 12 * 7 * 24 * 60 * 60 * 1000).toISOString().split("T")[0];
            break;
        case "monthly":
            dateFrom.value = new Date(today.getTime() - 12 * 30 * 24 * 60 * 60 * 1000).toISOString().split("T")[0];
            break;
        case "yearly":
            dateFrom.value = new Date(today.getTime() - 5 * 365 * 24 * 60 * 60 * 1000).toISOString().split("T")[0];
            break;
    }
    
    dateTo.value = today.toISOString().split("T")[0];
}

function exportReport() {
    // Create a simple CSV export
    const data = [
        ["Period", "Revenue", "Sales Count"],
        ' . json_encode(array_map(function($label, $revenue, $sales) {
            return [$label, $revenue, $sales];
        }, $chart_labels, $chart_revenue, $chart_sales)) . '
    ];
    
    const csvContent = data.map(row => row.join(",")).join("\\n");
    const blob = new Blob([csvContent], { type: "text/csv" });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = "revenue_report_' . date('Y-m-d') . '.csv";
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>';

require_once 'includes/footer.php';
?>
