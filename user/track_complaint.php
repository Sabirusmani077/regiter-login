<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Complaint Status Tracking';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Track Complaint Status</h2>
    <p>Enter complaint ID to get latest status updates instantly (AJAX).</p>
    <div class="grid-2">
      <input id="complaintId" type="number" placeholder="Enter Complaint ID">
      <button class="btn" onclick="trackComplaint()">Track</button>
    </div>
    <div id="statusResult" style="margin-top:14px;"></div>
</div>
<script>
function trackComplaint(){
  const id = document.getElementById('complaintId').value;
  if(!id){ alert('Please enter complaint ID'); return; }
  fetch('/user/track_api.php?id=' + encodeURIComponent(id))
    .then(res => res.json())
    .then(data => {
      const box = document.getElementById('statusResult');
      if(data.success){
        box.innerHTML = `<div class="panel"><h3>${data.subject}</h3><p>${data.description}</p><p>Status: <span class="badge ${data.badge}">${data.status}</span></p><small>Last Update: ${data.date}</small></div>`;
      } else {
        box.innerHTML = `<div class="alert alert-error">${data.message}</div>`;
      }
    });
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
