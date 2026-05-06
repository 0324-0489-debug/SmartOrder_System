<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once 'classes/Database.php';
require_once 'classes/Customer.php';
require_once 'classes/Order.php';

$database = new Database();
$db = $database->getConnection();

$customerObj = new Customer($db);
$orderObj = new Order($db);

if (isset($_POST['place_order'])) {
    $orderObj->create(
        $_POST['customer_id'],
        $_SESSION['user_id'],
        $_POST['product_name'],
        $_POST['price']
    );
    header("Location: orders.php"); exit();
}

$customers = $customerObj->readAll();
$orders = $orderObj->readAllWithDetails();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders — Smart Order System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
   <link rel="stylesheet" href = "assets/css/smart-order.css">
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

        <div class="page-title">Order Management</div>
        <div class="page-sub">Create new orders and view recent transactions.</div>

        <!-- New Order Form -->
        <div class="card-sos" style="margin-bottom:24px;">
            <div class="card-header-sos">
                <h4>🛒 Create New Order</h4>
            </div>
            <div class="card-body-sos">
                <form method="POST" class="form-sos">
                    <div class="field-sos" style="flex:1.5; min-width:170px;">
                        <label>Select Customer</label>
                        <select name="customer_id" class="select-sos" required>
                            <option value="">— Choose Customer —</option>
                            <?php while ($c = $customers->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['customer_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-sos" style="flex:2; min-width:180px;">
                        <label>Product Name</label>
                        <input type="text" name="product_name" class="input-sos" placeholder="e.g. Rice (5kg bag)" required>
                    </div>
                    <div class="field-sos" style="min-width:130px;">
                        <label>Price (₱)</label>
                        <input type="number" step="0.01" name="price" class="input-sos" placeholder="0.00" required>
                    </div>
                    <div class="field-sos" style="min-width:150px;">
                        <label>&nbsp;</label>
                        <button type="submit" name="place_order" class="btn-sos btn-success-sos" style="width:100%;">✓ Place Order</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card-sos">
            <div class="card-header-sos">
                <h4>🧾 Recent Transactions</h4>
            </div>
            <div style="overflow-x:auto;">
                <table class="table-sos">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Processed By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($o = $orders->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><span class="mono">#<?php echo htmlspecialchars($o['order_id']); ?></span></td>
                            <td style="color:var(--text); font-weight:500;"><?php echo htmlspecialchars($o['customer_name']); ?></td>
                            <td style="color:var(--text-dim);"><?php echo htmlspecialchars($o['product_name']); ?></td>
                            <td class="price-cell">₱<?php echo number_format($o['price'], 2); ?></td>
                            <td><span class="badge-sos badge-teal"><?php echo htmlspecialchars($o['staff_name']); ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>