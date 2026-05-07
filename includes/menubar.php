<?php
// includes/menubar.php  →  deployed to /var/www/html/socialnet/includes/menubar.php
//
// Expected to be included AFTER:
//   1. session_start()
//   2. require_login()
//   3. $page_title is set (plain string, NOT pre-escaped)

$_current_file = basename($_SERVER['PHP_SELF']);
$_nav_items = [
    'index.php'   => ['label' => 'Home',     'href' => '/socialnet/index.php'],
    'setting.php' => ['label' => 'Setting',  'href' => '/socialnet/setting.php'],
    'profile.php' => ['label' => 'Profile',  'href' => '/socialnet/profile.php'],
    'about.php'   => ['label' => 'About',    'href' => '/socialnet/about.php'],
    'signout.php' => ['label' => 'Sign Out', 'href' => '/socialnet/signout.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet — <?= htmlspecialchars($page_title ?? 'Page') ?></title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f0f2f5;
            color: #1c1e21;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        nav {
            background: #1877f2;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        nav .inner {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 0 16px;
        }
        nav .brand {
            font-size: 1.35rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
            padding: 14px 16px 14px 0;
            text-decoration: none;
            margin-right: auto;
        }
        nav a.nav-link {
            color: rgba(255,255,255,.85);
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 8px;
            transition: background .15s, color .15s;
            white-space: nowrap;
        }
        nav a.nav-link:hover       { background: rgba(255,255,255,.18); color: #fff; }
        nav a.nav-link.active      { background: rgba(255,255,255,.28); color: #fff; }
        nav a.nav-link.signout-lnk { color: #ffd6d6; }
        nav a.nav-link.signout-lnk:hover { background: rgba(255,60,60,.35); color: #fff; }

        /* ── Page wrapper ── */
        .page-wrapper {
            max-width: 960px;
            margin: 32px auto;
            padding: 0 16px;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,.12);
            padding: 28px 32px;
            margin-bottom: 20px;
        }
        .card h1 { font-size: 1.4rem; margin-bottom: 18px; color: #1877f2; }
        .card h2 { font-size: 1.1rem; margin-bottom: 14px; }

        /* ── Forms ── */
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"],
        textarea {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: .95rem;
            background: #fafafa;
            transition: border-color .2s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus,
        textarea:focus {
            outline: none;
            border-color: #1877f2;
            background: #fff;
        }
        textarea { resize: vertical; min-height: 110px; }
        .btn {
            display: inline-block;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
        }
        .btn:active { transform: scale(.97); }
        .btn-primary { background: #1877f2; color: #fff; }
        .btn-primary:hover { opacity: .9; }

        /* ── Alerts ── */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: .9rem;
        }
        .alert-success { background: #e6f4ea; color: #1e7e34; border-left: 4px solid #28a745; }
        .alert-error   { background: #fdecea; color: #c62828; border-left: 4px solid #e53935; }

        /* ── User list ── */
        .user-list { list-style: none; }
        .user-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .user-list li:last-child { border-bottom: none; }
        .avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: #1877f2;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1rem;
            flex-shrink: 0;
            text-transform: uppercase;
        }
        .user-list a { text-decoration: none; color: #1877f2; font-weight: 600; }
        .user-list a:hover { text-decoration: underline; }
        .user-meta { color: #777; font-size: .85rem; }

        /* ── Profile view ── */
        .profile-header {
            display: flex; align-items: center; gap: 20px; margin-bottom: 20px;
        }
        .profile-avatar {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: #1877f2;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 2rem;
            flex-shrink: 0;
            text-transform: uppercase;
        }
        .profile-info h2 { margin-bottom: 4px; }
        .profile-info .handle { color: #777; font-size: .9rem; }
        .profile-description { line-height: 1.6; color: #444; white-space: pre-wrap; }
        .empty-desc { color: #aaa; font-style: italic; }

        /* ── About ── */
        .about-row { display: flex; gap: 12px; margin-bottom: 10px; }
        .about-label { font-weight: 600; min-width: 140px; color: #555; }
    </style>
</head>
<body>

<nav>
    <div class="inner">
        <a class="brand" href="/socialnet/index.php">&#127758; SocialNet</a>
        <?php foreach ($_nav_items as $file => $item):
            $is_active  = ($file === $_current_file);
            $is_signout = ($file === 'signout.php');
            $classes    = 'nav-link'
                        . ($is_active  ? ' active'      : '')
                        . ($is_signout ? ' signout-lnk' : '');
        ?>
        <a class="<?= $classes ?>" href="<?= htmlspecialchars($item['href']) ?>">
            <?= htmlspecialchars($item['label']) ?>
        </a>
        <?php endforeach; ?>
    </div>
</nav>

<div class="page-wrapper">
