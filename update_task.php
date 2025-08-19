<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($_POST['id'], $_POST['title'], $_POST['description'], $_POST['deadline'], $_POST['priority']) &&
        isset($_POST['assigned_to']) && is_array($_POST['assigned_to'])
    ) {
        $taskId = intval($_POST['id']);
        $title = $_POST['title'];
        $description = $_POST['description'];
        $deadline = $_POST['deadline'];
        $priority = $_POST['priority'];
        $assignedUsers = $_POST['assigned_to']; // Array of user IDs

        // Update task info in `new_tasks` table
        $stmt = $conn->prepare("UPDATE new_tasks SET title = ?, description = ?, deadline = ?, priority = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $title, $description, $deadline, $priority, $taskId);

        if ($stmt->execute()) {
            // Remove old assignments
            $conn->query("DELETE FROM task_user WHERE task_id = $taskId");

            // Insert new assignments
            $assignStmt = $conn->prepare("INSERT INTO task_user (task_id, user_id) VALUES (?, ?)");
            foreach ($assignedUsers as $userId) {
                $assignStmt->bind_param("ii", $taskId, $userId);
                $assignStmt->execute();
            }

            $_SESSION['message'] = "Task updated successfully!";
            header("Location: tasks.php");
            exit();
        } else {
            $_SESSION['error'] = "Error updating task.";
            header("Location: edit_task.php?id=" . $taskId);
            exit();
        }

        $stmt->close();
        $assignStmt->close();
    } else {
        $_SESSION['error'] = "Invalid form data.";
        header("Location: tasks.php");
        exit();
    }
}
?>
