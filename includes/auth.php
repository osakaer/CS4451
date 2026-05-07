<?php
// includes/auth.php  →  deployed to /var/www/html/socialnet/includes/auth.php

/**
 * Redirect to the sign-in page if the user is not logged in.
 * Must be called AFTER session_start().
 */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: /socialnet/signin.php');
        exit;
    }
}

/**
 * Return basic info about the currently logged-in user from the session.
 */
function current_user(): array
{
    return [
        'id'       => $_SESSION['user_id']  ?? null,
        'username' => $_SESSION['username'] ?? null,
        'fullname' => $_SESSION['fullname'] ?? null,
    ];
}
