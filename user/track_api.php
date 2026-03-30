<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid complaint ID.']);
    exit;
}

$stmt = $pdo->prepare('SELECT complaint_id, subject, description, status, date FROM complaints WHERE complaint_id = ? AND user_id = ?');
$stmt->execute([$id, (int) $_SESSION['user_id']]);
$row = $stmt->fetch();

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Complaint not found for your account.']);
    exit;
}

$badge = $row['status'] === 'Resolved' ? 'resolved' : ($row['status'] === 'In Progress' ? 'progress' : 'pending');

echo json_encode([
    'success' => true,
    'subject' => $row['subject'],
    'description' => $row['description'],
    'status' => $row['status'],
    'badge' => $badge,
    'date' => $row['date']
]);
