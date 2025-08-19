<?php
include 'db_connect.php';
session_start();

$user_id = $_POST['user_id'];
$team_leader_id = $_SESSION['user_id'];

// Check if assigned to a task
$check = $conn->prepare("SELECT * FROM tasks WHERE assigned_to = ?");
$check->bind_param("i", $user_id);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo "Cannot remove member assigned to a task.";
    exit;
}

// Remove from team
$delete = $conn->prepare("DELETE FROM team_members WHERE user_id = ? AND team_leader_id = ?");
$delete->bind_param("ii", $user_id, $team_leader_id);
$delete->execute();

// Optional: downgrade role
$update = $conn->prepare("UPDATE users SET role = 'User' WHERE id = ?");
$update->bind_param("i", $user_id);
$update->execute();

header("Location: manageTeam.php");
?>
