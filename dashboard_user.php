<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once('db_connect.php');

$user_id = $_SESSION['user_id'];

// Filters
$status_filter = $_GET['status_filter'] ?? '';
$priority_filter = $_GET['priority_filter'] ?? '';

// User Info
$query = "SELECT name, role FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Tasks
$query = "SELECT nt.*, u.name AS assigned_by_name, u.email AS assigned_by_email 
          FROM new_tasks nt 
          LEFT JOIN users u ON nt.assigned_by = u.id 
          WHERE nt.assigned_to = ?";
$params = [$user_id];
$types = "i";

if (!empty($priority_filter)) {
    $query .= " AND nt.priority = ?";
    $params[] = $priority_filter;
    $types .= "s";
}
if (!empty($status_filter)) {
    $query .= " AND nt.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$tasks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Comments
$task_ids = array_column($tasks, 'id');
$comments = [];
if (count($task_ids) > 0) {
    $placeholders = implode(',', array_fill(0, count($task_ids), '?'));
    $types = str_repeat('i', count($task_ids));
    $sql = "SELECT tc.*, u.name as author_name 
            FROM task_comments tc 
            LEFT JOIN users u ON tc.user_id = u.id
            WHERE tc.task_id IN ($placeholders)
            ORDER BY tc.created_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$task_ids);
    $stmt->execute();
    $commentsResult = $stmt->get_result();
    while ($row = $commentsResult->fetch_assoc()) {
        $comments[] = $row;
    }
    $stmt->close();
}

// Notifications
$sqlNotif = "SELECT id, message, link, created_at FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5";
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | Task Master</title>
<link rel="stylesheet" href="dashboard_user.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .task-card { border: 1px solid #dcdcdc; padding: 20px; margin-bottom: 25px; border-radius: 10px; background: #fff; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
    .priority-badge, .status-badge { padding: 3px 8px; border-radius: 6px; font-size: 13px; font-weight: bold; color: white; }
    .priority-badge.high { background-color: #e74c3c; }
    .priority-badge.medium { background-color: #f39c12; }
    .priority-badge.low { background-color: #27ae60; }
    .status-badge.pending { background-color: #f1c40f; }
    .status-badge.completed { background-color: #2ecc71; }
    .status-badge.in-progress { background-color: #3498db; }
    .status-badge.rejected { background-color: #e74c3c; }
    .status-badge.approved { background-color: #2ecc71; } /* Approved style */
    .toggle-comments-btn { margin-top: 10px; background: #3498db; color: #fff; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
    .comments-container { display: none; background: #f0f0f0; padding: 12px; border-radius: 8px; margin-top: 10px; max-height: 250px; overflow-y: auto; }
    .comment-card { background: #fff; border-left: 3px solid #3498db; padding: 10px; margin-bottom: 10px; border-radius: 5px; }

    .star-approved { color: gold; font-size: 18px; margin-left: 8px; }
</style>
<script>
function toggleComments(taskId) {
    const container = document.getElementById("comments-" + taskId);
    const btn = document.getElementById("toggle-btn-" + taskId);
    if (container.style.display === "block") {
        container.style.display = "none";
        btn.innerText = "💬 Show Comments";
    } else {
        container.style.display = "block";
        btn.innerText = "💬 Hide Comments";
    }
}

function updateStatus(taskId) {
    const statusSelect = document.getElementById("status-" + taskId);
    const status = statusSelect.value;
    const msgSpan = document.getElementById("status-msg-" + taskId);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "update_status.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                msgSpan.innerText = "Status updated!";
                setTimeout(() => { msgSpan.innerText = ""; }, 2000);
            } else {
                msgSpan.innerText = "Error updating status.";
                msgSpan.style.color = "red";
            }
        }
    };
    xhr.send("task_id=" + encodeURIComponent(taskId) + "&status=" + encodeURIComponent(status));
}
</script>
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h2>Task Master</h2>
        <img src="logo.webp" alt="Profile Picture" class="profile-pic" />
        <h3><?php echo htmlspecialchars($user['role']); ?></h3>
        <ul>
            <li><a href="dashboard_user.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="group_details.php"><i class="fas fa-comments"></i> Chats</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <h1 class="welcome-text" style="flex: 1;">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>

            <div class="header-right" style="flex: 1; text-align: right; position: relative;">
                <div class="notification-bell">
                    <i class="fas fa-bell"></i>
                    <?php if ($notifCount > 0): ?>
                        <span class="notif-count"><?php echo $notifCount; ?></span>
                    <?php endif; ?>
                </div>
                <button onclick="window.location.href='logout.php';">Logout</button>
            </div>
        </div>

        <div class="task-overview">
            <h2>Your Assigned Tasks</h2>
            <?php if (empty($tasks)): ?>
                <p>No tasks assigned.</p>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <div class="task-card">
                        <h3>
                            <?php echo htmlspecialchars($task['title']); ?>
                            <?php if ($task['status'] === 'Approved') echo '<i class="fas fa-star star-approved" title="Approved"></i><i class="fas fa-star star-approved"></i><i class="fas fa-star star-approved"></i>'; ?>
                        </h3>
                        <p><strong>Assigned By:</strong> <?php echo htmlspecialchars($task['assigned_by_name'] ?? 'Unknown'); ?></p>
                        <p><strong>Description:</strong> <?php echo htmlspecialchars($task['description']); ?></p>
                        <p><strong>Priority:</strong> <span class="priority-badge <?php echo strtolower($task['priority']); ?>"><?php echo htmlspecialchars($task['priority']); ?></span></p>
                        <p><strong>Status:</strong> 
                            <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $task['status'])); ?>">
                                <?php echo htmlspecialchars($task['status']); ?>
                            </span>
                        </p>
                        <?php if ($task['status'] === 'Rejected' && !empty($task['rejection_reason'])): ?>
                            <p><strong>Reason for Rejection:</strong> <?php echo htmlspecialchars($task['rejection_reason']); ?></p>
                        <?php endif; ?>

                        <?php if ($task['status'] !== 'Approved'): ?>
                            <label for="status-<?php echo $task['id']; ?>">Update Status:</label>
                            <select name="status" id="status-<?php echo $task['id']; ?>" onchange="updateStatus(<?php echo $task['id']; ?>)">
                                <option value="Pending" <?php if ($task['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="In Progress" <?php if ($task['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                <option value="Completed" <?php if ($task['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                            </select>
                            <span id="status-msg-<?php echo $task['id']; ?>" style="margin-left:10px;color:green;"></span>

                            <button class="toggle-comments-btn" id="toggle-btn-<?php echo $task['id']; ?>" onclick="toggleComments(<?php echo $task['id']; ?>)">💬 Show Comments</button>
                            <div class="comments-container" id="comments-<?php echo $task['id']; ?>">
                                <?php
                                $task_comments = array_filter($comments, fn($c) => $c['task_id'] == $task['id']);
                                if (empty($task_comments)) {
                                    echo "<p>No comments yet.</p>";
                                } else {
                                    foreach ($task_comments as $comment):
                                        ?>
                                        <div class="comment-card">
                                            <p><strong><?= htmlspecialchars($comment['author_name']); ?>:</strong> <?= htmlspecialchars($comment['content']); ?></p>
                                            <small><?= htmlspecialchars($comment['created_at']); ?></small>
                                        </div>
                                    <?php endforeach;
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
