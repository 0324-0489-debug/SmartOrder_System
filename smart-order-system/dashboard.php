<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Smart Order System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href = "assets/css/smart-order.css">
    <style>
        .hero-greeting {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px 36px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        .hero-greeting::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(79,142,247,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text);
        }
        .hero-title span { color: var(--accent2); }
        .hero-sub {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-top: 6px;
        }
        .hero-badge {
            display: flex; align-items: center; gap: 8px;
            background: rgba(61,214,140,0.1);
            border: 1px solid rgba(61,214,140,0.2);
            color: var(--success);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--success);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .nav-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .nav-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 26px;
            text-decoration: none;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .nav-card::after {
            content: '→';
            position: absolute;
            bottom: 20px; right: 22px;
            font-size: 1.1rem;
            color: var(--text-muted);
            transition: transform 0.2s, color 0.2s;
        }
        .nav-card:hover {
            border-color: var(--border-bright);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }
        .nav-card:hover::after { transform: translateX(4px); color: var(--accent); }

        .nc-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 4px;
        }
        .nc-blue { background: rgba(79,142,247,0.12); }
        .nc-green { background: rgba(61,214,140,0.12); }
        .nc-teal { background: rgba(56,226,213,0.12); }
        .nc-orange { background: rgba(247,107,79,0.12); }
        .nc-purple { background: rgba(167,139,250,0.12); }

        .nc-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
        }
        .nc-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text);
        }
        .nc-desc {
            font-size: 0.825rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 14px;
        }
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
        <div class="hero-greeting">
            <div>
                <div class="hero-title">Hello, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span> 👋</div>
                <div class="hero-sub">Here's your control center. What would you like to do today?</div>
            </div>
            <div class="hero-badge">
                <div class="dot"></div>
                System Online
            </div>
        </div>

        <div class="section-title">Quick Navigation</div>
        <div class="nav-cards">
            <a href="customers.php" class="nav-card">
                <div class="nc-icon nc-blue">👥</div>
                <div class="nc-label">Management</div>
                <div class="nc-title">Customers</div>
                <div class="nc-desc">Add, view, or remove customer records.</div>
            </a>
            <a href="orders.php" class="nav-card">
                <div class="nc-icon nc-green">🛒</div>
                <div class="nc-label">Transactions</div>
                <div class="nc-title">Orders</div>
                <div class="nc-desc">Record new sales and track transactions.</div>
            </a>
            <a href="reports.php" class="nav-card">
                <div class="nc-icon nc-teal">📊</div>
                <div class="nc-label">Analytics</div>
                <div class="nc-title">Reports</div>
                <div class="nc-desc">View full sales and order history.</div>
            </a>
            <a href="about.php" class="nav-card">
                <div class="nc-icon nc-orange">ℹ️</div>
                <div class="nc-label">Info</div>
                <div class="nc-title">About</div>
                <div class="nc-desc">Learn about this system and its features.</div>
            </a>
            <a href="developers.php" class="nav-card">
                <div class="nc-icon nc-purple">🧑‍💻</div>
                <div class="nc-label">Team</div>
                <div class="nc-title">Developers</div>
                <div class="nc-desc">Meet the team behind this project.</div>
            </a>
        </div>
    </div>
</body>
</html>