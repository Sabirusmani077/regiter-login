<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || strlen($password) < 6) {
        set_flash('error', 'Please provide valid details (password min 6 chars).');
    } else {
        $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            set_flash('error', 'Email already registered.');
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users(name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hashed]);
            set_flash('success', 'Registration successful. Please login.');
            header('Location: /login.php');
            exit;
        }
    }
}

$pageTitle = 'User Registration';
include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:600px;margin:auto;">
    <h2>Create Account</h2>
    <form method="post" onsubmit="return validateRegister()">
        <div class="form-group"><label>Name</label><input type="text" name="name" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input id="regPass" type="password" name="password" minlength="6" required></div>
        <button class="btn" type="submit">Register</button>
    </form>
</div>
<script>
function validateRegister(){
  const pass = document.getElementById('regPass').value;
  if(pass.length < 6){ alert('Password must be at least 6 characters.'); return false; }
  return true;
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
