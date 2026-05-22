<?php
// socialnet/profile.php  →  deployed to /var/www/html/socialnet/profile.php
// URL: /socialnet/profile.php          (own profile)
//      /socialnet/profile.php?owner=X  (another user's profile)
 
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
 
session_start();
require_login();
 
$me  = current_user();
$pdo = get_db();
 
// ------------------------------------------------------------------
// Determine the profile owner
// ------------------------------------------------------------------
$owner_username = trim($_GET['owner'] ?? '');

if ($owner_username === '' || $owner_username === $me['username']) {
    // Own profile — no CSRF check needed, query by session user ID
    $stmt = $pdo->prepare(
        'SELECT id, username, fullname, description FROM account WHERE id = ?'
    );
    $stmt->execute([(int)$me['id']]);

} else {
    // Another user's profile — validate CSRF token first
    $token = $_GET['csrf'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        $page_title = 'Forbidden';
        include __DIR__ . '/includes/menubar.php';
        echo '<div class="card"><div class="alert alert-error">Forbidden: invalid CSRF token.</div></div>';
        include __DIR__ . '/includes/footer.php';
        exit;
    }

    // Token valid — query for the target user
    $stmt = $pdo->prepare(
        'SELECT id, username, fullname, description FROM account WHERE username = ?'
    );
    $stmt->execute([$owner_username]);
}

$owner = $stmt->fetch();
 
// ------------------------------------------------------------------
// If no user found, show an error page
// ------------------------------------------------------------------
if (!$owner) {
    $page_title = 'Profile Not Found';
    include __DIR__ . '/includes/menubar.php';
    echo '<div class="card"><div class="alert alert-error">User not found.</div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}
 
$is_own_profile = ((int)$owner['id'] === (int)$me['id']);
// NOTE: $page_title must be a plain (un-escaped) string; menubar.php handles escaping.
$page_title = $owner['fullname'] . "'s Profile";
 
include __DIR__ . '/includes/menubar.php';
?>
 
<div class="card">
    <?php if ($is_own_profile): ?>
        <p style="display:inline-block;background:#e8f0fe;color:#1877f2;
                  font-size:.8rem;font-weight:700;padding:3px 10px;border-radius:20px;
                  margin-bottom:14px;">
            &#10003; Your Profile
        </p>
    <?php endif; ?>
 
    <div class="profile-header">
        <div class="profile-avatar">
            <?= htmlspecialchars(strtoupper(substr($owner['fullname'], 0, 1))) ?>
        </div>
        <div class="profile-info">
            <h2><?= htmlspecialchars($owner['fullname']) ?></h2>
            <div class="handle">@<?= htmlspecialchars($owner['username']) ?></div>
        </div>
    </div>
 
    <hr style="border:none;border-top:1px solid #f0f0f0;margin:0 0 18px;">
 
    <h2 style="font-size:1rem;color:#555;margin-bottom:10px;">&#128221; About</h2>
 
    <?php if (!empty($owner['description'])): ?>
        <p class="profile-description"><?=$owner['description'] ?></p>
    <?php elseif ($is_own_profile): ?>
        <p class="empty-desc">
            You haven't written a description yet.
            <a href="/socialnet/setting.php">Add one in Settings</a>.
        </p>
    <?php else: ?>
        <p class="empty-desc">This user hasn't written a description yet.</p>
    <?php endif; ?>
</div>
 
<?php include __DIR__ . '/includes/footer.php'; ?>

