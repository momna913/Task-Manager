<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$task_id = $_POST['task_id'] ?? 0;
$content = trim($_POST['content'] ?? '');

if ($task_id == 0 || empty($content)) {
    echo "Task ID or Comment cannot be empty.";
    exit;
}

// Business Rule: Check if this user is assigned to this task
$sql_check = "SELECT assigned_to, assigned_by FROM tasks WHERE id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $task_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows == 0) {
    echo "Invalid task.";
    exit;
}

$row = $result_check->fetch_assoc();
$assigned_user_id = $row['assigned_to'];
$leader_id = $row['assigned_by']; // Team Leader who assigned the task

// Allow commenting only if user is assigned to task
if ($user_id != $assigned_user_id) {
    echo "You are not authorized to comment on this task.";
    exit;
}

// Insert comment
$sql = "INSERT INTO task_comments (task_id, author, content) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $task_id, $user_id, $content);

if ($stmt->execute()) {
    // ✅ Insert Notification for Team Leader
    $notif_msg = "New comment on Task ID $task_id";
    $link = "task_details.php?task_id=$task_id";
    $notif_sql = "INSERT INTO notifications (user_id, message, link, is_read) VALUES (?, ?, ?, 0)";
    $notif_stmt = $conn->prepare($notif_sql);
    $notif_stmt->bind_param("iss", $leader_id, $notif_msg, $link);
    $notif_stmt->execute();

    header("Location: task_details.php?task_id=" . $task_id);
    exit;
} else {
    echo "Error saving comment. Please try again.";
}
?>
