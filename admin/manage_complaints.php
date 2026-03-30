<?php
require_once __DIR__ . '/../includes/admin_auth_check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $id = (int) $_POST['delete_id'];
        $stmt = $pdo->prepare('DELETE FROM complaints WHERE complaint_id = ?');
        $stmt->execute([$id]);
        set_flash('success', 'Complaint deleted successfully.');
    } elseif (isset($_POST['complaint_id'], $_POST['status'])) {
        $id = (int) $_POST['complaint_id'];
        $status = $_POST['status'];
        $valid = ['Pending', 'In Progress', 'Resolved'];
        if (in_array($status, $valid, true)) {
            $stmt = $pdo->prepare('UPDATE complaints SET status = ? WHERE complaint_id = ?');
            $stmt->execute([$status, $id]);
            set_flash('success', 'Complaint status updated.');
        }
    }
    header('Location: /admin/manage_complaints.php');
    exit;
}

$search = sanitize_input($_GET['search'] ?? '');
$status = sanitize_input($_GET['status'] ?? '');

$sql = "SELECT c.complaint_id, u.name, c.subject, c.description, c.status, c.date
        FROM complaints c
        JOIN users u ON u.user_id = c.user_id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= ' AND (c.subject LIKE ? OR u.name LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($status !== '') {
    $sql .= ' AND c.status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY c.complaint_id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$complaints = $stmt->fetchAll();

$pageTitle = 'Manage Complaints';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Manage Complaints</h2>
    <form method="get" class="grid-3">
        <input type="text" name="search" placeholder="Search by subject/user" value="<?= htmlspecialchars($search); ?>">
        <select name="status">
            <option value="">All Status</option>
            <option value="Pending" <?= $status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="In Progress" <?= $status === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
            <option value="Resolved" <?= $status === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
        </select>
        <button class="btn" type="submit">Apply Filter</button>
    </form>

    <div class="table-wrap" style="margin-top:14px;">
        <table>
            <thead><tr><th>ID</th><th>User</th><th>Subject</th><th>Description</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($complaints as $c): ?>
                    <?php $badge = $c['status'] === 'Resolved' ? 'resolved' : ($c['status'] === 'In Progress' ? 'progress' : 'pending'); ?>
                    <tr>
                        <td>#<?= (int) $c['complaint_id']; ?></td>
                        <td><?= htmlspecialchars($c['name']); ?></td>
                        <td><?= htmlspecialchars($c['subject']); ?></td>
                        <td><?= htmlspecialchars($c['description']); ?></td>
                        <td><span class="badge <?= $badge; ?>"><?= htmlspecialchars($c['status']); ?></span></td>
                        <td><?= htmlspecialchars($c['date']); ?></td>
                        <td>
                            <form method="post" style="display:flex;gap:6px;flex-wrap:wrap;">
                                <input type="hidden" name="complaint_id" value="<?= (int) $c['complaint_id']; ?>">
                                <select name="status">
                                    <option>Pending</option><option>In Progress</option><option>Resolved</option>
                                </select>
                                <button class="btn" type="submit">Update</button>
                            </form>
                            <form method="post" onsubmit="return confirm('Delete this complaint?')">
                                <input type="hidden" name="delete_id" value="<?= (int) $c['complaint_id']; ?>">
                                <button class="btn secondary" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
