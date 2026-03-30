<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About';
include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>About OCMS</h1>
    <h3>Abstract</h3>
    <p>OCMS is a full-stack web platform designed to simplify complaint submission, monitoring, and resolution through secure workflows and role-based dashboards.</p>
    <h3>Introduction</h3>
    <p>Traditional complaint systems are often manual, slow, and lack transparency. OCMS digitizes the process and centralizes complaint life-cycle management.</p>
    <h3>Problem Statement</h3>
    <p>Organizations need a reliable platform to track complaints from creation to resolution while reducing communication gaps and response delays.</p>
    <h3>Objectives</h3>
    <ul><li>Enable seamless complaint registration.</li><li>Provide real-time status tracking to users.</li><li>Allow administrators to manage and analyze complaints efficiently.</li></ul>
    <h3>Methodology</h3>
    <p>The system uses PHP + MySQL with prepared statements, session-driven authorization, AJAX-based status updates, and responsive UI components.</p>
    <h3>Advantages</h3>
    <ul><li>Improved accountability</li><li>Faster resolution cycles</li><li>Data-driven decisions through visual reporting</li></ul>
    <h3>Scope</h3>
    <p>Suitable for colleges, municipalities, customer service centers, and internal enterprise helpdesks.</p>
    <h3>Conclusion</h3>
    <p>OCMS is a practical and scalable final-year BCA project, demonstrating complete CRUD, authentication, security, and analytics integration.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
