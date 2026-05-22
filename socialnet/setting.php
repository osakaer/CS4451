<?php
// socialnet/setting.php  →  deployed to /var/www/html/socialnet/setting.php
// URL: /socialnet/setting.php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

session_start();
require_login();

$user       = current_user();
$page_title = 'Settings';
$success    = '';

$pdo = get_db();

// Handle the save FIRST, before reading from DB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim($_POST['description'] ?? '');

    $upd = $pdo->prepare(
        'UPDATE account SET description = ? WHERE id = ?'
    );
    $upd->execute([$description, (int)$user['id']]);

    $success = 'Your profile description has been updated!';
    }
}

// Always re-read from DB so the textarea shows the true saved value
$stmt = $pdo->prepare('SELECT description FROM account WHERE id = ?');
$stmt->execute([(int)$user['id']]);
$row  = $stmt->fetch();
$current_description = $row['description'] ?? '';

include __DIR__ . '/includes/menubar.php';
?>

<div class="card">
    <h1>&#9881; Settings</h1>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <p style="color:#555;margin-bottom:18px;">
        Editing profile for
        <strong>@<?= htmlspecialchars($user['username']) ?></strong>
    </p>

    <form method="POST" action="">
        <div class="form-group">
            <label for="description">Profile Description</label>
            <textarea id="description" name="description"
                      placeholder="Tell others a little about yourself…"
                      rows="6"><?= htmlspecialchars($current_description) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        &nbsp;
        <a href="/socialnet/profile.php"
           style="font-size:.9rem;color:#1877f2;text-decoration:none;">
            View my profile &rarr;
        </a>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
