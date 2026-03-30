<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="card">
        <h1>Online Complaint Management System</h1>
        <p>File, track, and resolve complaints with transparency and speed. OCMS delivers a secure, professional, and analytics-driven workflow for users and administrators.</p>
        <a class="btn" href="/register.php"><i class="fa-solid fa-user-plus"></i> Get Started</a>
        <a class="btn secondary" href="/login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    </div>
    <div class="card">
        <h2>Why OCMS?</h2>
        <ul>
            <li>Real-time complaint tracking</li>
            <li>Role-based dashboards</li>
            <li>Secure authentication & session handling</li>
            <li>Insightful analytics with Chart.js</li>
        </ul>
    </div>
</section>
<section class="grid-3" style="margin-top:20px;">
    <article class="card"><h3><i class="fa-solid fa-bolt"></i> Fast Submission</h3><p>Raise complaints in under a minute with validated forms.</p></article>
    <article class="card"><h3><i class="fa-solid fa-eye"></i> Transparent Tracking</h3><p>Get instant status updates: Pending, In Progress, or Resolved.</p></article>
    <article class="card"><h3><i class="fa-solid fa-chart-line"></i> Smart Insights</h3><p>Visual analytics for better complaint management decisions.</p></article>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
