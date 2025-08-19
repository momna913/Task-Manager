<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = $_POST['comment_id'] ?? null;
    $task_id = $_POST['task_id'] ?? null;
    $reply_text = $_POST['reply_text'] ?? '';
    
    if ($comment_id && $task_id && !empty($reply_text)) {
        $sql = "INSERT INTO replies (comment_id, user_id, reply_text, created_at, reply_to) VALUES (?, ?, ?, NOW(), NULL)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $comment_id, $user_id, $reply_text);
        
        if ($stmt->execute()) {
            // Redirect back to dashboard or stay on same page
            header("Location: dashboard_leader.php");
            exit();
        } else {
            echo "Error saving reply: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "All fields are required!";
    }
} else {
    echo "Invalid request method.";
}
?>
