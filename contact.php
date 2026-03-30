<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact';
include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Contact Us</h1>
    <p>Email: support@ocms.local</p>
    <p>Phone: +91 98765 43210</p>
    <p>Address: Department of Computer Applications, Demo Campus</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
