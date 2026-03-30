<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please login to continue.'];
    header('Location: /login.php');
    exit;
}
?>
