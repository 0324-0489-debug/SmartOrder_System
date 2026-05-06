<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($_POST) {
    $login_user = $user->login($_POST['username'], $_POST['password']);
    if ($login_user) {
        $_SESSION['user_id'] = $login_user['id'];
        $_SESSION['username'] = $login_user['username'];
        header("Location: dashboard.php");
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Smart Order System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0e1a;
            --surface: #141b2d;
            --surface2: #1a2340;
            --border: rgba(99,179,237,0.1);
            --border-bright: rgba(79,142,247,0.3);
            --accent: #4f8ef7;
            --accent2: #38e2d5;
            --text: #e8edf7;
            --text-muted: #6a7a9a;
            --danger: #f76b4f;
            --radius: 16px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            background: var(--bg);
            background-image:
                radial-gradient(ellipse 70% 60% at 50% -10%, rgba(79,142,247,0.1) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 80% 90%, rgba(56,226,213,0.06) 0%, transparent 50%);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-wrap {
            width: 100%;
            max-width: 420px;
            animation: fadeUp 0.5s ease both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(24px); }
            to { opacity:1; transform: translateY(0); }
        }
        .brand-block {
            text-align: center;
            margin-bottom: 36px;
        }
        .brand-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 14px;
            box-shadow: 0 8px 32px rgba(79,142,247,0.3);
        }
        .brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text);
        }
        .brand-sub {
            font-size: 0.825rem;
            color: var(--text-muted);
            margin-top: 4px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 36px;
        }
        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .card-sub {
            font-size: 0.825rem;
            color: var(--text-muted);
            margin-bottom: 28px;
        }
        .alert-err {
            background: rgba(247,107,79,0.1);
            border: 1px solid rgba(247,107,79,0.25);
            color: #fca995;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }
        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--text-muted);
            margin-bottom: 7px;
        }
        .field input {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--text);
            padding: 12px 15px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,142,247,0.15);
        }
        .field input::placeholder { color: #3a4a6a; }
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-family: 'Syne', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            letter-spacing: 0.03em;
        }
        .btn-login:hover {
            background: #6a9ef8;
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(79,142,247,0.35);
        }
        .footer-note {
            text-align: center;
            margin-top: 24px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="brand-block">
            <div class="brand-icon">📦</div>
            <div class="brand-name">Smart Order System</div>
            <div class="brand-sub">Order management for small businesses</div>
        </div>
        <div class="card">
            <div class="card-title">Welcome back</div>
            <div class="card-sub">Sign in to your account to continue</div>
            <?php if(isset($error)): ?>
            <div class="alert-err">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="field">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter your username" required autofocus>
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-login">Sign In →</button>
            </form>
        </div>
        <div class="footer-note">ITEL 203 — Smart Order Management System</div>
    </div>
</body>
</html>