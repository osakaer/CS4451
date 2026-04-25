<?php
// 1. FORCE ERRORS TO SHOW (This helps find the 500 error cause)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. DATABASE SETTINGS (Matches your 'socialnet_db' from the previous step)
$host    = '127.0.0.1';
$db_name = 'socialnet_db'; 
$db_user = 'myuser'; 
$db_pass = 'mypassword'; // If you set a password in Adminer, put it here
$message = "";
$error   = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If the connection fails, it will now print the error instead of giving a 500
    die("Database Connection failed: " . $e->getMessage());
}

// 3. LOGIC HANDLING
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- SIGN UP LOGIC ---
    if (isset($_POST['register'])) {
        $fullname    = trim($_POST['fullname']);
        $username    = trim($_POST['username']);
        $password    = $_POST['password'];
        $description = trim($_POST['description']);

        if (!empty($fullname) && !empty($username) && !empty($password)) {
            $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (fullname, username, password, description) VALUES (?, ?, ?, ?)");
                $stmt->execute([$fullname, $username, $hashed_pass, $description]);
                $message = "Registration successful! You can now sign in.";
            } catch (PDOException $e) {
                $error = "Error: Username might already exist.";
            }
        } else {
            $error = "Please fill in all fields.";
        }
    }

    // --- SIGN IN LOGIC ---
    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if (!empty($username) && !empty($password)) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['fullname'] = $user['fullname'];
                
                header("Location: home.php");
                exit(); 
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Please enter both fields.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SocialNet - Login & Register</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0b1120; color: #e2e8f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: #1e293b; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); width: 100%; max-width: 400px; border: 1px solid #334155; }
        h2 { text-align: center; color: #3b82f6; }
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 0.9rem; }
        .error { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #ef4444; }
        .success { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid #10b981; }
        input, textarea { width: 100%; padding: 12px; margin: 8px 0; border-radius: 6px; border: 1px solid #334155; background: #0f172a; color: white; box-sizing: border-box; }
        button { width: 100%; padding: 12px; margin-top: 10px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; background: #3b82f6; color: white; }
        button:hover { background: #2563eb; }
        .toggle { text-align: center; margin-top: 15px; font-size: 0.85rem; color: #94a3b8; cursor: pointer; text-decoration: underline; }
        .hidden { display: none; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($error): ?> <div class="alert error"><?php echo $error; ?></div> <?php endif; ?>
    <?php if ($message): ?> <div class="alert success"><?php echo $message; ?></div> <?php endif; ?>

    <div id="login-form">
        <h2>Sign In</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <div class="toggle" onclick="toggle()">Need an account? Register</div>
    </div>

    <div id="register-form" class="hidden">
        <h2>Register</h2>
        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <textarea name="description" placeholder="Bio/Description"></textarea>
            <button type="submit" name="register" style="background:#10b981">Create Account</button>
        </form>
        <div class="toggle" onclick="toggle()">Have an account? Sign In</div>
    </div>
</div>

<script>
    function toggle() {
        document.getElementById('login-form').classList.toggle('hidden');
        document.getElementById('register-form').classList.toggle('hidden');
    }
</script>

</body>
</html>
