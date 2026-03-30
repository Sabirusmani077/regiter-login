<?php
require_once __DIR__ . '/../includes/admin_auth_check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$stats = $pdo->query("SELECT
COUNT(*) total,
SUM(status='Resolved') resolved,
SUM(status='Pending') pending,
SUM(status='In Progress') in_progress
FROM complaints")->fetch();

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="sidebar-layout">
    <aside class="sidebar">
        <h3>Admin Menu</h3>
        <a href="/admin/dashboard.php">Dashboard</a>
        <a href="/admin/manage_complaints.php">Manage Complaints</a>
    </aside>
    <section>
        <div class="stats">
            <div class="stat-card"><h3>Total</h3><p><?= (int) ($stats['total'] ?? 0); ?></p></div>
            <div class="stat-card"><h3>Resolved</h3><p><?= (int) ($stats['resolved'] ?? 0); ?></p></div>
            <div class="stat-card"><h3>Pending</h3><p><?= (int) ($stats['pending'] ?? 0); ?></p></div>
        </div>

        <div class="card" style="margin-top:16px;">
            <h3>Complaint Analytics</h3>
            <canvas id="complaintChart" height="120"></canvas>
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('complaintChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Pending', 'In Progress', 'Resolved'],
        datasets: [{
            label: 'Complaint Count',
            data: [<?= (int) ($stats['pending'] ?? 0); ?>, <?= (int) ($stats['in_progress'] ?? 0); ?>, <?= (int) ($stats['resolved'] ?? 0); ?>],
            backgroundColor: ['#f59e0b', '#3b82f6', '#22c55e']
        }]
    },
    options: { responsive: true }
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
