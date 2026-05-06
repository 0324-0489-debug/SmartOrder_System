<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once 'classes/Database.php';
require_once 'classes/Customer.php';

$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);

if (isset($_POST['add_customer'])) {
    $customer->create($_POST['name'], $_POST['email'], $_POST['phone']);
    header("Location: customers.php"); exit();
}

if (isset($_GET['delete_id'])) {
    $customer->delete($_GET['delete_id']);
    header("Location: customers.php"); exit();
}

$all_customers = $customer->readAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers — Smart Order System</title>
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

        <div class="page-title">Customer Management</div>
        <div class="page-sub">Add and manage your customer records.</div>

        <!-- Add Customer Form -->
        <div class="card-sos" style="margin-bottom:24px;">
            <div class="card-header-sos">
                <h4>👤 Add New Customer</h4>
            </div>
            <div class="card-body-sos">
                <form method="POST" class="form-sos">
                    <div class="field-sos" style="flex:2; min-width:180px;">
                        <label>Full Name</label>
                        <input type="text" name="name" class="input-sos" placeholder="e.g. Juan dela Cruz" required>
                    </div>
                    <div class="field-sos" style="flex:2; min-width:180px;">
                        <label>Email Address</label>
                        <input type="email" name="email" class="input-sos" placeholder="email@example.com">
                    </div>
                    <div class="field-sos" style="flex:1.5; min-width:150px;">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="input-sos" placeholder="09XX-XXX-XXXX">
                    </div>
                    <div class="field-sos" style="min-width:130px;">
                        <label>&nbsp;</label>
                        <button type="submit" name="add_customer" class="btn-sos btn-primary-sos" style="width:100%;">+ Add Customer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Customer Table -->
        <div class="card-sos">
            <div class="card-header-sos">
                <h4>👥 Customer List</h4>
            </div>
            <div style="overflow-x:auto;">
                <table class="table-sos">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $all_customers->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><span class="mono">#<?php echo htmlspecialchars($row['id']); ?></span></td>
                            <td style="color:var(--text); font-weight:500;"><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?: '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['phone'] ?: '—'); ?></td>
                            <td>
                                <a href="customers.php?delete_id=<?php echo $row['id']; ?>"
                                   class="btn-sos btn-danger-sos"
                                   style="font-size:0.8rem; padding:6px 14px;"
                                   onclick="return confirm('Remove this customer?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>