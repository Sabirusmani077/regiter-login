<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | OCMS' : 'OCMS'; ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script defer src="/js/main.js"></script>
</head>
<body>
<div id="loader" class="loader-wrapper"><div class="loader"></div></div>
<header class="top-nav">
    <div class="brand"><i class="fa-solid fa-shield-heart"></i> OCMS</div>
    <button id="menuToggle" class="menu-toggle"><i class="fa-solid fa-bars"></i></button>
    <nav id="mainNav">
        <a href="/index.php">Home</a>
        <a href="/about.php">About</a>
        <a href="/contact.php">Contact</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="/user/dashboard.php">Dashboard</a>
            <a href="/profile.php">Profile</a>
            <a href="/logout.php">Logout</a>
        <?php elseif (!empty($_SESSION['admin_id'])): ?>
            <a href="/admin/dashboard.php">Admin Panel</a>
            <a href="/logout.php">Logout</a>
        <?php else: ?>
            <a href="/login.php">User Login</a>
            <a href="/register.php">Register</a>
            <a href="/admin/login.php">Admin Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-container fade-in">
<?= function_exists('display_flash') ? display_flash() : ''; ?>
