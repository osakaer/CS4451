<?php
// socialnet/about.php  →  deployed to /var/www/html/socialnet/about.php
// URL: /socialnet/about.php

require_once __DIR__ . '/includes/auth.php';

session_start();
require_login();

$page_title = 'About';

include __DIR__ . '/includes/menubar.php';
?>

<div class="card">
    <h1>&#128220; About This App</h1>

    <div style="margin-bottom:28px;">
        <div class="about-row">
            <span class="about-label">Application</span>
            <span>SocialNet</span>
        </div>
        <div class="about-row">
            <span class="about-label">Tech Stack</span>
            <span>PHP &middot; MySQL &middot; Nginx &middot; Linux</span>
        </div>
        <div class="about-row">
            <span class="about-label">Version</span>
            <span>1.0.0</span>
        </div>
    </div>

    <hr style="border:none;border-top:1px solid #f0f0f0;margin-bottom:28px;">

    <h2 style="margin-bottom:16px;">&#127891; Developer</h2>
    <div class="about-row">
        <span class="about-label">Student Name</span>
        <span>Nguyen Hung</span>          
    </div>
    <div class="about-row">
        <span class="about-label">Troy Student ID</span>
        <span>1695200</span>              
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

