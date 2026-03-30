<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Admin access required.'];
    header('Location: /admin/login.php');
    exit;
}
?>
