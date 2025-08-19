<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "Unauthorized";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $task_id = $_POST['task_id'] ?? null;
    $status = $_POST['status'] ?? null;

    if (!$task_id || !$status) {
        http_response_code(400);
        echo "Invalid request. Task ID or Status missing.";
        exit();
    }

    // Check if user is assigned to this task
    $stmt = $conn->prepare("SELECT id, title, assigned_by, status FROM new_tasks WHERE id = ? AND assigned_to = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        http_response_code(403);
        echo "You are not authorized to update this task.";
        exit();
    }
    $taskData = $res->fetch_assoc();
    $stmt->close();

    // ❌ Prevent status change if task already Approved
    if ($taskData['status'] === 'Approved') {
        http_response_code(403);
        echo "Cannot change status. Task already approved by Team Leader.";
        exit();
    }

    // Update task status
    $stmt = $conn->prepare("UPDATE new_tasks SET status = ? WHERE id = ? AND assigned_to = ?");
    $stmt->bind_param("sii", $status, $task_id, $user_id);
    if ($stmt->execute()) {
        echo "Status updated";

        // ✅ Insert notification for Team Leader if task is marked Completed
        if ($status === "Completed") {
            $leader_id = $taskData['assigned_by'];
            $task_title = $taskData['title'];

            $message = "Task '{$task_title}' has been marked as Completed by the user.";
            $link = "dashboard_leader.php"; // Change to specific task page if needed

            $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, message, link, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
            $notifStmt->bind_param("iss", $leader_id, $message, $link);
            $notifStmt->execute();
            $notifStmt->close();
        }

    } else {
        http_response_code(500);
        echo "Failed to update status: " . $stmt->error;
    }

} else {
    http_response_code(405);
    echo "Invalid request method.";
}
?>
