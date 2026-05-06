<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once 'classes/Database.php';
require_once 'classes/Order.php';

$database = new Database();
$db = $database->getConnection();
$orderObj = new Order($db);

$orders = $orderObj->readAllWithDetails();

// Collect all rows first so we can compute totals
$rows = [];
$grand_total = 0;
while ($o = $orders->fetch(PDO::FETCH_ASSOC)) {
    $rows[] = $o;
    $grand_total += $o['price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports — Smart Order System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href = "assets/css/smart-order.css">
    <style>
        .summary-strip {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .summary-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 26px;
            flex: 1;
            min-width: 160px;
        }
        .summary-box .s-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }
        .summary-box .s-value {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
        }
        .total-row td {
            border-top: 2px solid var(--border-bright) !important;
            padding-top: 16px !important;
            font-weight: 700;
            color: var(--text) !important;
        }
        .total-row .price-cell { color: var(--success) !important; font-size: 1.05rem; }
    </style>
</head>
<body>
    <nav class="sos-nav">
        <a href="dashboard.php" class="brand">
            <div class="brand-icon">📦</div>
            Smart Order System
        </a>
        <div class="nav-right">
            <span class="nav-user">Logged in as <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></span>
            <a href="logout.php" class="btn-sos btn-danger-sos">Logout</a>
        </div>
    </nav>

    <div class="page-shell">
        <a href="dashboard.php" class="btn-sos btn-ghost" style="margin-bottom:24px;">← Back to Dashboard</a>

        <div class="page-title">Sales Report</div>
        <div class="page-sub">Complete order and revenue overview.</div>

        <!-- Summary Strip -->
        <div class="summary-strip">
            <div class="summary-box">
                <div class="s-label">Total Orders</div>
                <div class="s-value text-accent"><?php echo count($rows); ?></div>
            </div>
            <div class="summary-box">
                <div class="s-label">Total Revenue</div>
                <div class="s-value" style="color:var(--success);">₱<?php echo number_format($grand_total, 2); ?></div>
            </div>
        </div>

        <!-- Report Table -->
        <div class="card-sos">
            <div class="card-header-sos">
                <h4>📋 Full Transaction History</h4>
            </div>
            <div style="overflow-x:auto;">
                <table class="table-sos">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Product Ordered</th>
                            <th>Amount Paid</th>
                            <th>Staff In-Charge</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rows as $o): ?>
                        <tr>
                            <td><span class="mono">#<?php echo htmlspecialchars($o['order_id']); ?></span></td>
                            <td style="color:var(--text); font-weight:500;"><?php echo htmlspecialchars($o['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($o['product_name']); ?></td>
                            <td class="price-cell">₱<?php echo number_format($o['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($o['staff_name']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="3" style="text-align:right; color:var(--text-muted); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.08em;">Grand Total</td>
                            <td class="price-cell">₱<?php echo number_format($grand_total, 2); ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>