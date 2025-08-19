<?php
session_start();
include("db_connect.php");

if (!isset($_POST['group_id'], $_POST['message'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid request']);
    exit;
}

$group_id = intval($_POST['group_id']);
$message = trim($_POST['message']);

if ($message === '') {
    echo json_encode(['status' => 'error', 'msg' => 'Message cannot be empty']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Prevent SQL Injection
$message = mysqli_real_escape_string($conn, $message);

$query = "INSERT INTO group_messages (group_id, user_id, message) VALUES ($group_id, $user_id, '$message')";

if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Database error']);
}
?>
