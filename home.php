<?php
session_start();

// Check if the username is in the session
if (!isset($_SESSION['username'])) {
    // If NOT logged in, redirect to login page
    header("Location: signin.php");
    exit();
}

// If we reach here, the user is logged in
$username = $_SESSION['username'];
$fullname = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - SocialNet</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0b1120; color: #e2e8f0; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .welcome-card { background: #1e293b; padding: 3rem; border-radius: 12px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.5); border: 1px solid #334155; }
        h1 { color: #3b82f6; }
        .user-info { font-size: 1.2rem; margin: 20px 0; color: #94a3b8; }
        .logout-btn { display: inline-block; padding: 10px 20px; background: #ef4444; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; }
        .logout-btn:hover { background: #dc2626; }
    </style>
</head>
<body>

<div class="welcome-card">
    <h1>Welcome Home!</h1>
    <p class="user-info">
        Hello, <strong><?php echo htmlspecialchars($fullname); ?></strong>!<br>
        Logged in as: <em>@<?php echo htmlspecialchars($username); ?></em>
    </p>
    
    <p>This is your private dashboard. Only you can see this.</p>
    
    <br>
    <a href="logout.php" class="logout-btn">Log Out</a>
</div>

</body>
</html>
