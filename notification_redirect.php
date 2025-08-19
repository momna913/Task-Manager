<?php
include 'db.php';
session_start();

$notifId = $_GET['id'];

// Mark notification as read
$sql = "UPDATE notifications SET is_read = 1 WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $notifId);
$stmt->execute();

// Find notification details
$sql = "SELECT type, related_id FROM notifications WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $notifId);
$stmt->execute();
$result = $stmt->get_result();
$notif = $result->fetch_assoc();

// Redirect based on type
switch($notif['type']) {
    case 'task_assign':
        header("Location: tasks.php?task_id=" . $notif['related_id']);
        break;
    case 'chat':
        header("Location: chat.php?chat_id=" . $notif['related_id']);
        break;
    case 'comment':
    case 'reply':
        header("Location: notifications.php?comment_id=" . $notif['related_id']);
        break;
    case 'task_complete':
        header("Location: tasks.php?task_id=" . $notif['related_id']);
        break;
    default:
        header("Location: dashboard_user.php");
}
exit;
?>
