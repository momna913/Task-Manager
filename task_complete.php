<?php
include 'db.php';
session_start();

$taskId = $_POST['task_id'];
$userId = $_SESSION['id']; // jisne complete kiya

// Task update
$update = $conn->prepare("UPDATE tasks SET status='Completed' WHERE id=?");
$update->bind_param("i", $taskId);
$update->execute();

// Find task ka leader
$sql = "SELECT team_leader_id, title FROM tasks WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $taskId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$leaderId = $row['team_leader_id'];
$taskTitle = $row['title'];

// Insert notification
$msg = "Task '{$taskTitle}' has been marked as Completed.";
$insert = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
$insert->bind_param("is", $leaderId, $msg);
$insert->execute();

echo "Task Completed!";
?>
