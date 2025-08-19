<?php
session_start();
include 'db_connect.php';

// Check if user is logged in and is Team Leader
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Team Leader') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['name'];
$role = $_SESSION['role'];
$status_filter = $_GET['status_filter'] ?? '';

/* 🔔 Fetch Notifications */
$sqlNotif = "SELECT id, message, link, created_at 
             FROM notifications 
             WHERE user_id = ? AND is_read = 0 
             ORDER BY created_at DESC LIMIT 5";
$stmtNotif = $conn->prepare($sqlNotif);
$stmtNotif->bind_param("i", $user_id);
$stmtNotif->execute();
$resultNotif = $stmtNotif->get_result();
$notifications = $resultNotif->fetch_all(MYSQLI_ASSOC);

$sqlCount = "SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->bind_param("i", $user_id);
$stmtCount->execute();
$countResult = $stmtCount->get_result()->fetch_assoc();
$notifCount = $countResult['cnt'];

/* Fetch Tasks Assigned BY This Team Leader (with optional filter) */
if (!empty($status_filter)) {
    $assignedByQuery = $conn->prepare("
        SELECT new_tasks.*, users.name AS assigned_to_name, users.email AS assigned_to_email
        FROM new_tasks
        JOIN users ON new_tasks.assigned_to = users.id
        WHERE new_tasks.assigned_by = ? AND new_tasks.status = ?
    ");
    $assignedByQuery->bind_param("is", $user_id, $status_filter);
} else {
    $assignedByQuery = $conn->prepare("
        SELECT new_tasks.*, users.name AS assigned_to_name, users.email AS assigned_to_email
        FROM new_tasks
        JOIN users ON new_tasks.assigned_to = users.id
        WHERE new_tasks.assigned_by = ?
    ");
    $assignedByQuery->bind_param("i", $user_id);
}
$assignedByQuery->execute();
$assignedByResult = $assignedByQuery->get_result();
$assignedByTasks = $assignedByResult->fetch_all(MYSQLI_ASSOC);
$assignedByQuery->close();

// Count Pending Tasks
$pending_count = 0;
foreach ($assignedByTasks as $task) {
    if ($task['status'] === 'Pending') $pending_count++;
}

// Fetch Completed Tasks Pending Approval
$stmt = $conn->prepare("
    SELECT new_tasks.id, new_tasks.title, new_tasks.description, new_tasks.assigned_to, users.name AS assigned_to_name
    FROM new_tasks
    JOIN users ON new_tasks.assigned_to = users.id
    WHERE new_tasks.assigned_by = ? AND new_tasks.status = 'Completed'
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tasks_for_approval = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Leader Dashboard | Task Master</title>
<link rel="stylesheet" href="dashboard_leader.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
<style>
/* 🔔 Notification Dropdown */
.notification {
  position: relative;
  display: inline-block;
}
.notification .badge {
  position: absolute;
  top: -5px;
  right: -10px;
  background: red;
  color: white;
  border-radius: 50%;
  padding: 3px 7px;
  font-size: 12px;
}
.notification-dropdown {
  display: none;
  position: absolute;
  top: 25px;
  right: 0;
  background: white;
  width: 280px;
  box-shadow: 0px 4px 6px rgba(0,0,0,0.2);
  border-radius: 5px;
  z-index: 999;
}
.notification-dropdown ul {
  list-style: none;
  margin: 0;
  padding: 0;
}
.notification-dropdown ul li {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}
.notification-dropdown ul li a {
  text-decoration: none;
  color: #333;
  display: block;
}
.notification:hover .notification-dropdown {
  display: block;
}
</style>
</head>
<body>

<aside class="sidebar">
<h2>Task Master</h2>
<img src="logo.webp" alt="Profile Picture">
<h3><?php echo htmlspecialchars($role); ?></h3>
<ul>
<li><a href="dashboard_leader.php"><i class="fas fa-home"></i> Dashboard</a></li>
<li><a href="tasks.php"><i class="fas fa-tasks"></i> Create/Assign Tasks</a></li>
<li><a href="manageTeam.php"><i class="fas fa-users"></i> Team Management</a></li>
<li><a href="all_notifications.php"><i class="fas fa-calendar-alt"></i> Deadlines & Reminders</a></li>
<li><a href="task_report.php"><i class="fas fa-chart-line"></i> Reports</a></li>
<li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
<li><a href="group_details.php"><i class="fas fa-comments"></i> Chat</a></li>
<li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
</ul>
</aside>

<div class="main">
<div class="header">
<div class="header-left">Welcome, <?php echo htmlspecialchars($username); ?>!</div>
<div class="filter-bar">
<form method="get">
<select name="status_filter">
<option value="">--Filter by Status--</option>
<option value="Pending" <?php if ($status_filter=='Pending') echo 'selected'; ?>>Pending</option>
<option value="Completed" <?php if ($status_filter=='Completed') echo 'selected'; ?>>Completed</option>
<option value="Submitted" <?php if ($status_filter=='Submitted') echo 'selected'; ?>>Submitted</option>
</select>
<button type="submit">Apply</button>
</form>
</div>

<!-- 🔔 Updated Notifications Bell -->
<div class="header-right" style="position: relative;">
  <div class="notification">
    <i class="fas fa-bell fa-lg"></i>
    <?php if ($notifCount > 0): ?>
      <span class="badge"><?php echo $notifCount; ?></span>
    <?php endif; ?>
    <div class="notification-dropdown">
      <ul>
        <?php if (!empty($notifications)): ?>
          <?php foreach ($notifications as $notif): ?>
            <li>
              <a href="<?php echo htmlspecialchars($notif['link']); ?>">
                <?php echo htmlspecialchars($notif['message']); ?><br>
                <small><?php echo date('M d, H:i', strtotime($notif['created_at'])); ?></small>
              </a>
            </li>
          <?php endforeach; ?>
          <li style="text-align:center;">
            <a href="notifications.php">View All</a>
          </li>
        <?php else: ?>
          <li><em>No new notifications</em></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
  <button onclick="window.location.href='logout.php';">Logout</button>
</div>
</div>


<div class="card-container">

<!-- Tasks Assigned by Leader -->
<div class="card" id="tasks">
<h2>Tasks You Assigned</h2>
<?php if (empty($assignedByTasks)): ?>
<p>You haven't assigned any tasks yet.</p>
<?php else: 
$task_ids = array_column($assignedByTasks, 'id');
$comments = [];
if (!empty($task_ids)) {
    $placeholders = implode(',', array_fill(0, count($task_ids), '?'));
    $types = str_repeat('i', count($task_ids));
    $sql = "SELECT tc.*, u.name AS author_name FROM task_comments tc JOIN users u ON tc.user_id = u.id WHERE tc.task_id IN ($placeholders) ORDER BY tc.created_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$task_ids);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $comments[$row['task_id']][] = $row;
    $stmt->close();
}
?>
<?php foreach ($assignedByTasks as $task): ?>
<div class="task" data-task-id="<?php echo $task['id']; ?>">
<strong><?php echo htmlspecialchars($task['title']); ?></strong><br>
Assigned To: <?php echo htmlspecialchars($task['assigned_to_name']); ?> (<?php echo htmlspecialchars($task['assigned_to_email']); ?>)<br>
Status: <strong><?php echo htmlspecialchars($task['status']); ?></strong><br>

Deadline: <?php echo htmlspecialchars($task['deadline']); ?><br><br>

<button class="toggle-comments-btn" onclick="toggleComments(<?php echo $task['id']; ?>)">Show Comments</button>

<div class="comments-container" id="comments-<?php echo $task['id']; ?>">
<h4>User Comments:</h4>
<?php
$task_comments = $comments[$task['id']] ?? [];
if (empty($task_comments)) echo "<p><em>No comments yet.</em></p>";
else foreach ($task_comments as $c): ?>
<div class="comment-card">
<p><strong><?php echo htmlspecialchars($c['author_name']); ?>:</strong> <?php echo nl2br(htmlspecialchars($c['content'])); ?></p>
<small>Posted on <?php echo date('M d, Y H:i', strtotime($c['created_at'])); ?></small>

<!-- Reply Form -->
<form action="reply_comment.php" method="POST">
<input type="hidden" name="comment_id" value="<?php echo $c['id']; ?>">
<input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
<textarea name="reply_text" placeholder="Write a reply..." rows="2" required></textarea>
<button type="submit">Reply</button>
</form>

<?php
$rr = $conn->prepare("
SELECT r.reply_text, r.created_at, u.name AS replier_name
FROM replies r
JOIN users u ON r.user_id = u.id
WHERE r.comment_id = ?
ORDER BY r.created_at ASC
");
$rr->bind_param("i", $c['id']);
$rr->execute();
$replies = $rr->get_result();
while ($reply = $replies->fetch_assoc()):
?>
<div class="reply">
<strong><?php echo htmlspecialchars($reply['replier_name']); ?>:</strong> <?php echo nl2br(htmlspecialchars($reply['reply_text'])); ?><br>
<small>Replied on <?php echo date('M d, Y H:i', strtotime($reply['created_at'])); ?></small>
</div>
<?php endwhile; $rr->close(); ?>
</div>
<?php endforeach; ?>

</div>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>

<!-- Tasks Pending Approval -->
<div class="card" id="approvals">
<h2>Tasks Pending Approval</h2>
<?php if (empty($tasks_for_approval)) : ?>
    <p>No tasks pending approval.</p>
<?php else: ?>
    <?php foreach ($tasks_for_approval as $task): ?>
        <div class="task" data-task-id="<?php echo $task['id']; ?>">
            <h3><?php echo htmlspecialchars($task['title']); ?></h3>
            <p><strong>Assigned To:</strong> <?php echo htmlspecialchars($task['assigned_to_name']); ?></p>

            <form method="post" action="handle_approval.php" class="approval-form">
                <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">

                <button type="submit" name="action" value="approve">Approve</button>
                <button type="button" class="reject-btn">Reject</button><br>

                <div class="rejection-comment-container" style="display:none; margin-top:10px;">
                    <label>Rejection Reason:</label><br>
                    <textarea name="rejection_reason" rows="3" placeholder="Enter reason for rejection..." required></textarea><br>
                    <button type="submit" name="action" value="reject">Submit Rejection</button>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<script>
// Toggle rejection textarea
document.querySelectorAll('.approval-form').forEach(form => {
    const rejectBtn = form.querySelector('.reject-btn');
    const commentContainer = form.querySelector('.rejection-comment-container');

    rejectBtn.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent any default form submit
        commentContainer.style.display = (commentContainer.style.display === 'block') ? 'none' : 'block';
    });
});
</script>

<script>
// Reject button toggle
document.querySelectorAll('.approval-form').forEach(form => {
    const rejectBtn = form.querySelector('.reject-btn');
    const commentBox = form.querySelector('.rejection-comment-container');

    rejectBtn.addEventListener('click', function() {
        commentBox.style.display = (commentBox.style.display === 'block') ? 'none' : 'block';
    });
});
</script>


<script>
function toggleComments(taskId) {
    const section = document.getElementById('comments-' + taskId);
    const button = section.previousElementSibling;
    if (section.style.display === 'none' || section.style.display === '') {
        section.style.display = 'block';
        button.textContent = 'Hide Comments';
    } else {
        section.style.display = 'none';
        button.textContent = 'Show Comments';
    }
}

// Reject button toggle
document.querySelectorAll('.approval-form').forEach(form => {
    const rejectBtn = form.querySelector('.reject-btn');
    const commentBox = form.querySelector('.rejection-comment-container');
    rejectBtn.addEventListener('click', function() {
        commentBox.style.display = (commentBox.style.display === 'block') ? 'none' : 'block';
    });
});

// AJAX Status Update
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const taskId = this.dataset.taskId;
        const status = this.value;

        fetch('update_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${taskId}&status=${encodeURIComponent(status)}`
        })
        .then(response => response.text())
        .then(data => {
            console.log(data); // optional feedback
            alert('Status updated successfully!');
        })
        .catch(err => console.error('Error:', err));
    });
});
</script>

</body>
</html>
