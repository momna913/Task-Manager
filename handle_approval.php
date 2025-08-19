<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Team Leader') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $rejection_reason = $_POST['rejection_reason'] ?? '';

    if (!$task_id || !$action) {
        $_SESSION['error'] = "Invalid request.";
        header('Location: dashboard_leader.php');
        exit();
    }

    $rejection_reason = trim($rejection_reason);

    // Get task info (to notify user)
    $stmtTask = $conn->prepare("SELECT assigned_to, title FROM new_tasks WHERE id = ?");
    $stmtTask->bind_param("i", $task_id);
    $stmtTask->execute();
    $taskResult = $stmtTask->get_result();
    if ($taskResult->num_rows === 0) {
        $_SESSION['error'] = "Task not found.";
        header('Location: dashboard_leader.php');
        exit();
    }
    $task = $taskResult->fetch_assoc();
    $stmtTask->close();

    $assigned_user = $task['assigned_to'];
    $task_title = $task['title'];

    if ($action === 'approve') {
        // ✅ Approve task
        $stmt = $conn->prepare("UPDATE new_tasks SET status = 'Approved', rejection_reason = NULL WHERE id = ? AND assigned_by = ?");
        $stmt->bind_param("ii", $task_id, $_SESSION['user_id']);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['success'] = "Task approved successfully.";

            // 🔔 Send notification to user
            $message = "Your task '{$task_title}' has been approved by the Team Leader.";
            $link = "dashboard_user.php";

            $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, message, link, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
            $notifStmt->bind_param("iss", $assigned_user, $message, $link);
            $notifStmt->execute();
            $notifStmt->close();

        } else {
            $_SESSION['error'] = "Task approval failed or task not found.";
        }

        $stmt->close();

    } elseif ($action === 'reject') {
        if (empty($rejection_reason)) {
            $_SESSION['error'] = "Please provide a rejection reason.";
            header('Location: dashboard_leader.php');
            exit();
        }

        // ❌ Reject task
        $stmt = $conn->prepare("UPDATE new_tasks SET status = 'Rejected', rejection_reason = ? WHERE id = ? AND assigned_by = ?");
        $stmt->bind_param("sii", $rejection_reason, $task_id, $_SESSION['user_id']);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['success'] = "Task rejected successfully.";

            // 🔔 Send notification to user
            $message = "Your task '{$task_title}' has been rejected by the Team Leader. Reason: {$rejection_reason}";
            $link = "dashboard_user.php";

            $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, message, link, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
            $notifStmt->bind_param("iss", $assigned_user, $message, $link);
            $notifStmt->execute();
            $notifStmt->close();

        } else {
            $_SESSION['error'] = "Task rejection failed or task not found.";
        }

        $stmt->close();

    } else {
        $_SESSION['error'] = "Unknown action.";
    }
} else {
    $_SESSION['error'] = "Invalid request method.";
}

header('Location: dashboard_leader.php');
exit();
?>
