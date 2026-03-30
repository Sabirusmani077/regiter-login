<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT user_id, name, password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        set_flash('success', 'Welcome back, ' . $user['name'] . '!');
        header('Location: /user/dashboard.php');
        exit;
    }

    set_flash('error', 'Invalid login credentials.');
}

$pageTitle = 'User Login';
include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:500px;margin:auto;">
    <h2>User Login</h2>
    <form method="post">
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button class="btn" type="submit">Login</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
