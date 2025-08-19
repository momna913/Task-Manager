<?php
session_start();
include 'db_connect.php';

// Check if task ID is provided
if (isset($_GET['id'])) {
    $taskId = $_GET['id'];

    // Delete task from database
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $taskId);

    if ($stmt->execute()) {
        // Redirect back to tasks page with success message
        $_SESSION['message'] = "Task deleted successfully!";
        header("Location: tasks.php");
        exit();
    } else {
        // Handle error
        $_SESSION['error'] = "There was an error deleting the task.";
        header("Location: tasks.php");
        exit();
    }

    $stmt->close();
} else {
    // If no task ID is provided, redirect back to tasks page
    header("Location: tasks.php");
    exit();
}
?>
