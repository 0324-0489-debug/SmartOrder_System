<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About — Smart Order System</title>
    <link rel="stylesheet" href="assets/css/smart-order.css">
</head>
<body style="background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif;">
    <div class="container mt-5" style="max-width: 800px; margin: 0 auto; padding: 20px;">
        <a href="dashboard.php" class="btn-sos" style="text-decoration: none; display: inline-block; margin-bottom: 20px; background: var(--surface2);">← Back to Dashboard</a>
        
        <div class="card-sos p-5" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 40px;">
            <h1 style="font-family: 'Syne'; color: var(--accent); margin-bottom: 10px;">Smart Order Management</h1>
            <p style="color: var(--text-dim); margin-bottom: 30px;">Digital solutions for modern business tracking.</p>
            
            <div class="divider"></div>
            
            <h4 class="text-teal mb-3" style="color: var(--accent2);">The Vision</h4>
            <p style="line-height: 1.6;">This system is designed for small business owners to bridge the gap between manual logging and digital efficiency. By utilizing <strong>PHP OOP</strong> and <strong>Relational Databases</strong>, we ensure that every transaction is secure, traceable, and organized.</p>
            
            <div class="row mt-4" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="stat-card" style="background: var(--surface2); padding: 20px; border-radius: 12px;">
                    <div class="stat-label">Security</div>
                    <div class="stat-title">PDO Protection</div>
                </div>
                <div class="stat-card" style="background: var(--surface2); padding: 20px; border-radius: 12px;">
                    <div class="stat-label">Architecture</div>
                    <div class="stat-title">Object-Oriented</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>