<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$userId = current_user_id();
$stmt = $pdo->prepare('SELECT name, email FROM users WHERE user_id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

$pageTitle = 'Profile';
include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:700px;margin:auto;">
    <h2>My Profile</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
