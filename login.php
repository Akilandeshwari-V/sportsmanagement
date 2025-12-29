<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid_email = "admin@example.com";
    $valid_password = "sports123";

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === $valid_email && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $email;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SportsPro Login</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:#e5ecff;
        }
        .wrapper {
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }
        .login-card {
            width:100%;
            max-width:950px;
            background:#fff;
            border-radius:24px;
            overflow:hidden;
            display:flex;
            box-shadow:0 20px 40px rgba(15, 35, 95, 0.25);
        }
        .login-left {
            flex:1;
            background:linear-gradient(135deg,#0052cc,#1a73e8);
            color:#fff;
            padding:48px 40px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }
        .brand-title {
            font-size:28px;
            font-weight:700;
            letter-spacing:1px;
        }
        .brand-subtitle {
            margin-top:16px;
            font-size:14px;
            max-width:260px;
            opacity:0.9;
        }
        .stats {
            margin-top:40px;
            display:flex;
            gap:32px;
            font-size:13px;
        }
        .stats span {
            display:block;
            font-size:18px;
            font-weight:600;
        }
        .login-right {
            flex:1;
            padding:48px 40px;
            background:#f7f8fc;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .login-right h2 {
            font-size:22px;
            margin-bottom:8px;
        }
        .login-right p {
            font-size:13px;
            color:#6b7280;
            margin-bottom:24px;
        }
        form label {
            font-size:13px;
            color:#4b5563;
            display:block;
            margin-bottom:6px;
        }
        form input {
            width:100%;
            padding:10px 12px;
            border-radius:8px;
            border:1px solid #d1d5db;
            font-size:14px;
            margin-bottom:16px;
        }
        form input:focus {
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 1px #2563eb33;
        }
        .btn-primary {
            width:100%;
            border:none;
            border-radius:999px;
            padding:10px 16px;
            background:#2563eb;
            color:#fff;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            margin-top:4px;
        }
        .btn-primary:hover {
            background:#1d4ed8;
        }
        .bottom-text {
            margin-top:16px;
            font-size:12px;
            text-align:center;
            color:#6b7280;
        }
        .bottom-text span {
            color:#111827;
            font-weight:600;
        }
        .error {
            color:#b91c1c;
            font-size:13px;
            margin-bottom:10px;
        }
        @media (max-width:768px) {
            .login-card { flex-direction:column; }
            .login-left { padding:32px 24px; }
            .login-right { padding:32px 24px; }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="login-card">

        <div class="login-left">
            <div>
                <div class="brand-title">SPORTSPRO</div>
                <div class="brand-subtitle">
                    Complete sports performance and tournament management platform.
                </div>
            </div>
            <div class="stats">
                <div><span>500+</span>Players</div>
                <div><span>50+</span>Teams</div>
                <div><span>200+</span>Matches</div>
            </div>
        </div>

        <div class="login-right">
            <h2>WELCOME BACK</h2>
            <p>Sign in to continue to your dashboard.</p>

            <?php if (!empty($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="admin@example.com" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="sports123" required>

                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <div class="bottom-text">
                Use <span>admin@example.com</span> / <span>sports123</span> to log in.
            </div>
        </div>

    </div>
</div>
</body>
</html>
