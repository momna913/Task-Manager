<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id']; // Logged-in user
    $task_id = intval($_POST['task_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');

    if ($task_id <= 0 || empty($content)) {
        $_SESSION['error'] = "⚠️ Invalid task or empty comment!";
        header("Location: dashboard_user.php");
        exit();
    }

    // Check user exists
    $stmtCheck = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmtCheck->bind_param("i", $user_id);
    $stmtCheck->execute();
    $stmtCheck->store_result();
    if ($stmtCheck->num_rows === 0) {
        $_SESSION['error'] = "⚠️ Invalid user!";
        $stmtCheck->close();
        header("Location: dashboard_user.php");
        exit();
    }
    $stmtCheck->close();

    // Insert comment
    $stmt = $conn->prepare("INSERT INTO task_comments (task_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $task_id, $user_id, $content);
    if ($stmt->execute()) {

        // ✅ Notify the leader (assigned_by)
        $stmtTask = $conn->prepare("SELECT assigned_by, title FROM new_tasks WHERE id = ?");
        $stmtTask->bind_param("i", $task_id);
        $stmtTask->execute();
        $stmtTask->bind_result($leader_id, $task_title);
        $stmtTask->fetch();
        $stmtTask->close();

        if ($leader_id != $user_id) { // Don't notify self
            $commenter_name = '';
            $stmtName = $conn->prepare("SELECT name FROM users WHERE id = ?");
            $stmtName->bind_param("i", $user_id);
            $stmtName->execute();
            $stmtName->bind_result($commenter_name);
            $stmtName->fetch();
            $stmtName->close();

            $message = "New comment on task \"$task_title\" by $commenter_name";
            $stmtNotif = $conn->prepare("INSERT INTO notifications (user_id, type, message, is_read) VALUES (?, 'task_comment', ?, 0)");
            $stmtNotif->bind_param("is", $leader_id, $message);
            $stmtNotif->execute();
            $stmtNotif->close();
        }

        $_SESSION['success'] = "✅ Comment added successfully!";
    } else {
        $_SESSION['error'] = "❌ Failed to add comment: " . $stmt->error;
    }
    $stmt->close();

    header("Location: dashboard_user.php");
    exit();
}
?>
