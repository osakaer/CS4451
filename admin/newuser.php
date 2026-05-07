<?php
// admin/newuser.php  →  deployed to /var/www/html/admin/newuser.php
// URL: /admin/newuser.php

// From /var/www/html/admin/, the includes live one level up inside socialnet/includes/
require_once __DIR__ . '/../socialnet/includes/db.php';

session_start();

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';

    if ($username === '' || $fullname === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username must be between 3 and 50 characters.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username may only contain letters, numbers, and underscores.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo  = get_db();
        $stmt = $pdo->prepare('SELECT id FROM account WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username "' . htmlspecialchars($username) . '" is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = $pdo->prepare(
                'INSERT INTO account (username, fullname, password) VALUES (?, ?, ?)'
            );
            $ins->execute([$username, $fullname, $hash]);
            $success = 'User "' . htmlspecialchars($username) . '" created successfully!';
            // Clear POST values so the form is empty after success
            $_POST = [];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — New User</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #1c1e21;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            color: #fff;
        }
        .admin-badge {
            display: inline-block;
            background: #e53935;
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .card {
            background: #fff;
            color: #1c1e21;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,.4);
            padding: 36px 40px;
            width: 100%;
            max-width: 440px;
        }
        h1 { font-size: 1.5rem; color: #1877f2; margin-bottom: 24px; text-align: center; }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: .95rem;
            background: #fafafa;
            transition: border-color .2s;
        }
        input:focus { outline: none; border-color: #1877f2; background: #fff; }
        .btn {
            width: 100%;
            padding: 11px;
            background: #1877f2;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity .15s;
        }
        .btn:hover { opacity: .9; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: .9rem; }
        .alert-success { background: #e6f4ea; color: #1e7e34; border-left: 4px solid #28a745; }
        .alert-error   { background: #fdecea; color: #c62828; border-left: 4px solid #e53935; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: .85rem;
            color: #888;
            text-decoration: none;
        }
        .back-link:hover { color: #ccc; }
    </style>
</head>
<body>
<div style="text-align:center">
    <span class="admin-badge">&#9881; Admin Panel</span>
</div>

<div class="card">
    <h1>Create New User</h1>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                   placeholder="e.g. john_doe" maxlength="50" required autofocus>
        </div>
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname"
                   value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>"
                   placeholder="e.g. John Doe" maxlength="100" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Min. 6 characters" required>
        </div>
        <div class="form-group">
            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm"
                   placeholder="Repeat password" required>
        </div>
        <button class="btn" type="submit">Create Account</button>
    </form>
</div>

<a class="back-link" href="/socialnet/signin.php">&#8592; Go to Sign In</a>
</body>
</html>
