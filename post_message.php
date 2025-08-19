<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$team_id = $_SESSION['team_id'];
$message = trim($_POST['message']);

if ($message != "") {
    $stmt = $conn->prepare("INSERT INTO team_chat_messages (team_id, sender_id, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $team_id, $user_id, $message);
    $stmt->execute();
}
header("Location: team_chat.php");
?>
