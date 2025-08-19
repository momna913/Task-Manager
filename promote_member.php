<?php
include 'db_connect.php';
session_start();

$user_id = $_POST['user_id'];
$team_leader_id = $_SESSION['user_id'];

// Optional: Check if this user is in their team

$update = $conn->prepare("UPDATE users SET role = 'Team Leader' WHERE id = ?");
$update->bind_param("i", $user_id);
$update->execute();

header("Location: manageTeam.php");
?>
