<?php
// socialnet/index.php  →  deployed to /var/www/html/socialnet/index.php
// URL: /socialnet/index.php
 
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
 
session_start();
$csrf = ensure_csrf_token();
require_login();   // redirects to signin.php if not logged in
 
$user       = current_user();
$page_title = 'Home';
 
// Fetch all OTHER users for the people list
$pdo  = get_db();
$stmt = $pdo->prepare(
    'SELECT username, fullname FROM account WHERE id <> ? ORDER BY fullname ASC'
);
$stmt->execute([(int)$user['id']]);
$others = $stmt->fetchAll();
 
include __DIR__ . '/includes/menubar.php';
?>
 
<!-- Welcome card -->
<div class="card">
    <h1>Welcome back, <?= htmlspecialchars($user['fullname']) ?>! &#128075;</h1>
    <div style="display:flex;align-items:center;gap:16px;margin-top:8px;">
        <div class="profile-avatar" style="width:56px;height:56px;font-size:1.5rem;">
            <?= htmlspecialchars(strtoupper(substr($user['fullname'], 0, 1))) ?>
        </div>
        <div>
            <div style="font-weight:700;font-size:1.05rem;">
                <?= htmlspecialchars($user['fullname']) ?>
            </div>
            <div style="color:#777;font-size:.9rem;">
                @<?= htmlspecialchars($user['username']) ?>
            </div>
        </div>
    </div>
</div>
 
<!-- People list -->
<div class="card">
    <h2>&#128101; People on SocialNet</h2>
    <?php if (empty($others)): ?>
        <p style="color:#aaa;font-style:italic;">
            No other users yet. Ask the admin to add more accounts.
        </p>
    <?php else: ?>
        <ul class="user-list">
            <?php foreach ($others as $u): ?>
            <li>
                <div class="avatar">
                    <?= htmlspecialchars(strtoupper(substr($u['fullname'], 0, 1))) ?>
                </div>
                <div style="flex:1;">
                    <div style="font-weight:700;">
                        <?= htmlspecialchars($u['fullname']) ?>
                    </div>
                    <div class="user-meta">@<?= htmlspecialchars($u['username']) ?></div>
                </div>
                <a href="/socialnet/profile.php?owner=<?= urlencode($u['username']) ?>"
                 "/socialnet/profile.php?owner=<?= urlencode($u['username']) ?>&csrf=<?= $csrf ?>"
			  style="display:inline-block;padding:6px 16px;background:#1877f2;color:#fff;
                          border-radius:6px;text-decoration:none;font-size:.85rem;font-weight:600;
                          white-space:nowrap;">
                    View Profile
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
 
<?php include __DIR__ . '/includes/footer.php'; ?>
 

