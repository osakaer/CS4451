<?php
// socialnet/signin.php  →  deployed to /var/www/html/socialnet/signin.php
// URL: /socialnet/signin.php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

session_start();

// Already logged in → go directly to Home
if (!empty($_SESSION['user_id'])) {
    header('Location: /socialnet/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
	$pdo = get_db();

        // ATT-5 VULNERABLE: raw query, no prepared statement
        try {
            $result = $pdo->query(
                "SELECT id, username, fullname FROM account WHERE username = '$username'"
            );
            $user = $result->fetch();
        } catch (Exception $e) {
            die("<pre>SQL ERROR: " . $e->getMessage() . "</pre>");
        }

        if ($user) {
            // ATT-7 VULNERABLE: no session_regenerate_id() — session fixation possible
	    session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            header('Location: /socialnet/index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet — Sign In</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        .signin-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            width: 100%;
            max-width: 400px;
        }
        .brand {
            font-size: 2.2rem;
            font-weight: 900;
            color: #1877f2;
            letter-spacing: -1px;
        }
        .tagline { color: #65676b; font-size: 1rem; text-align: center; }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.15);
            padding: 24px 24px 28px;
            width: 100%;
        }
        .form-group { margin-bottom: 14px; }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 13px 15px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            background: #fafafa;
            transition: border-color .2s;
        }
        input:focus { outline: none; border-color: #1877f2; background: #fff; }
        .btn-signin {
            width: 100%;
            padding: 13px;
            background: #1877f2;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .15s;
        }
        .btn-signin:hover { opacity: .9; }
        .divider { border: none; border-top: 1px solid #ddd; margin: 20px 0; }
        .btn-create {
            display: block;
            text-align: center;
            padding: 12px;
            background: #42b72a;
            color: #fff;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: opacity .15s;
        }
        .btn-create:hover { opacity: .9; }
        .alert {
            padding: 11px 15px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: .9rem;
            background: #fdecea;
            color: #c62828;
            border-left: 4px solid #e53935;
        }
    </style>
</head>
<body>
<div class="signin-wrap">
    <div class="brand">&#127758; SocialNet</div>
    <div class="tagline">Connect with friends and the world around you.</div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <input type="text" name="username"
                       placeholder="Username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       maxlength="50" required autofocus>
            </div>
            <div class="form-group">
                <input type="password" name="password"
                       placeholder="Password" required>
            </div>
            <button class="btn-signin" type="submit">Log In</button>
        </form>

        <hr class="divider">

        <a class="btn-create" href="/admin/newuser.php">Create New Account</a>
    </div>
</div>
</body>
</html>
