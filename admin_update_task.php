<?php
session_start();

// Ensure the user is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

require_once('db_connect.php');

// Validate input
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $deadline = $_POST['deadline'] ?? null;
    $status = $_POST['status'] ?? '';
    $priority = $_POST['priority'] ?? '';

    // Check required fields
    if (!$task_id || !$title || !$status || !$priority) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header("Location: admin_edit_task.php?id=" . urlencode($task_id));
        exit();
    }

    // Update query
    $stmt = $conn->prepare("UPDATE new_tasks SET title = ?, description = ?, deadline = ?, status = ?, priority = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $title, $description, $deadline, $status, $priority, $task_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Task updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to update task.";
    }

    header("Location: admin_manage_tasks.php");
    exit();
} else {
    // Invalid request
    $_SESSION['error'] = "Invalid request.";
    header("Location: admin_manage_tasks.php");
    exit();
}
?>
