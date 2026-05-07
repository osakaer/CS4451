<?php
// socialnet/signout.php  →  deployed to /var/www/html/socialnet/signout.php
// URL: /socialnet/signout.php

session_start();

// 1. Clear all session variables
$_SESSION = [];

// 2. Expire the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Destroy the server-side session
session_destroy();

// 4. Redirect to Sign In (Home would redirect there anyway, but this is explicit)
header('Location: /socialnet/signin.php');
exit;
