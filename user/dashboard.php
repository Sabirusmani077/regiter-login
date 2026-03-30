<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$userId = current_user_id();
$statsStmt = $pdo->prepare("SELECT
COUNT(*) total,
SUM(status='Resolved') resolved,
SUM(status='Pending') pending
FROM complaints WHERE user_id = ?");
$statsStmt->execute([$userId]);
$stats = $statsStmt->fetch();

$recentStmt = $pdo->prepare('SELECT complaint_id, subject, status, date FROM complaints WHERE user_id = ? ORDER BY complaint_id DESC LIMIT 5');
$recentStmt->execute([$userId]);
$recent = $recentStmt->fetchAll();

$pageTitle = 'User Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="sidebar-layout">
    <aside class="sidebar">
        <h3>User Menu</h3>
        <a href="/user/dashboard.php">Dashboard</a>
        <a href="/user/register_complaint.php">Register Complaint</a>
        <a href="/user/track_complaint.php">Track Complaint</a>
        <a href="/profile.php">Profile</a>
    </aside>
    <section>
        <div class="stats">
            <div class="stat-card"><h3>Total</h3><p><?= (int) ($stats['total'] ?? 0); ?></p></div>
            <div class="stat-card"><h3>Resolved</h3><p><?= (int) ($stats['resolved'] ?? 0); ?></p></div>
            <div class="stat-card"><h3>Pending</h3><p><?= (int) ($stats['pending'] ?? 0); ?></p></div>
        </div>

        <div class="card" style="margin-top:16px;">
            <h3>Recent Complaints</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Subject</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($recent as $row): ?>
                        <?php
                        $statusClass = $row['status'] === 'Resolved' ? 'resolved' : ($row['status'] === 'In Progress' ? 'progress' : 'pending');
                        ?>
                        <tr>
                            <td>#<?= (int) $row['complaint_id']; ?></td>
                            <td><?= htmlspecialchars($row['subject']); ?></td>
                            <td><span class="badge <?= $statusClass; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
                            <td><?= htmlspecialchars($row['date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
