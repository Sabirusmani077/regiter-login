<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT admin_id, username, password FROM admin WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = (int) $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['username'];
        set_flash('success', 'Admin login successful.');
        header('Location: /admin/dashboard.php');
        exit;
    }

    set_flash('error', 'Invalid admin credentials.');
}

$pageTitle = 'Admin Login';
include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width:500px;margin:auto;">
    <h2>Admin Login</h2>
    <form method="post">
        <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button class="btn" type="submit">Login as Admin</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
