<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = sanitize_input($_POST['subject'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');

    if (strlen($subject) < 5 || strlen($description) < 10) {
        set_flash('error', 'Subject must be 5+ characters and description 10+ characters.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO complaints(user_id, subject, description, status, date) VALUES(?, ?, ?, "Pending", NOW())');
        $stmt->execute([current_user_id(), $subject, $description]);
        set_flash('success', 'Complaint submitted successfully.');
        header('Location: /user/dashboard.php');
        exit;
    }
}

$pageTitle = 'Complaint Registration';
include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width:760px;margin:auto;">
    <h2>Complaint Registration</h2>
    <form method="post" onsubmit="return validateComplaint()">
        <div class="form-group"><label>Subject</label><input id="subject" type="text" name="subject" required></div>
        <div class="form-group"><label>Description</label><textarea id="description" name="description" rows="6" required></textarea></div>
        <button class="btn" type="submit"><i class="fa-solid fa-paper-plane"></i> Submit Complaint</button>
    </form>
</div>
<script>
function validateComplaint(){
    const s = document.getElementById('subject').value.trim();
    const d = document.getElementById('description').value.trim();
    if(s.length < 5 || d.length < 10){
        alert('Please enter proper complaint details.');
        return false;
    }
    return true;
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
