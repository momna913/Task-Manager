<?php
include 'db_connect.php';
session_start();

$email = $_POST['email'];
$role = $_POST['role'];
$team_leader_id = $_SESSION['user_id'];

// Check if user exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];

    // Check if already in team
    $checkTeam = $conn->prepare("SELECT * FROM team_members WHERE user_id = ? AND team_leader_id = ?");
    $checkTeam->bind_param("ii", $user_id, $team_leader_id);
    $checkTeam->execute();
    if ($checkTeam->get_result()->num_rows > 0) {
        echo "This user is already part of your team.";
        exit;
    }

    // Add to team
    $insert = $conn->prepare("INSERT INTO team_members (team_leader_id, user_id) VALUES (?, ?)");
    $insert->bind_param("ii", $team_leader_id, $user_id);
    $insert->execute();

    // Update role
    $update = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $update->bind_param("si", $role, $user_id);
    $update->execute();

    header("Location: manageTeam.php");
} else {
    echo "Email not found in system.";
}
?>
