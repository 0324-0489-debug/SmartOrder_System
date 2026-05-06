<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Developers — Smart Order System</title>
    <link rel="stylesheet" href="assets/css/smart-order.css">
    <style>
        .dev-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px; }
        .dev-card { text-align: center; padding: 30px; transition: 0.3s; border: 1px solid var(--border); }
        .dev-card:hover { transform: translateY(-10px); border-color: var(--accent); background: var(--surface2); }
        .avatar { width: 70px; height: 70px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: bold; font-size: 1.5rem; }
    </style>
</head>
<body style="background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif;">
    <div class="container mt-5" style="max-width: 1000px; margin: 0 auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <a href="dashboard.php" class="btn-sos" style="text-decoration: none; background: var(--surface2);">Back to Dashboard</a>
            <h1 style="font-family: 'Syne'; margin-top: 20px; font-size: 2.5rem;">Meet the Team</h1>
            <p style="color: var(--text-muted);">ITEL 203 - Group 4 Performance Task</p>
        </div>

        <div class="dev-grid">
            <div class="card-sos dev-card">
                <div class="avatar" style="background: var(--accent);">WU</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">Wendy Urriquia</h3>
                <div class="stat-label" style="color: var(--accent);">Lead Developer</div>
            </div>
            <div class="card-sos dev-card">
                <div class="avatar" style="background: var(--success);">JL</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">James Lavapiez</h3>
                <div class="stat-label" style="color: var(--success);">Database Specialist</div>
            </div>
            <div class="card-sos dev-card">
                <div class="avatar" style="background: var(--accent2);">DV</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">Dirk Villapando</h3>
                <div class="stat-label" style="color: var(--accent2);">UI/UX Designer</div>
            </div>
            <div class="card-sos dev-card">
                <div class="avatar" style="background: var(--warning);">RC</div>
                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">Russel Carada</h3>
                <div class="stat-label" style="color: var(--warning);">QA Engineer</div>
            </div>
        </div>
    </div>
</body>
</html>