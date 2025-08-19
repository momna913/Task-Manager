<?php
// Include the database connection file
include 'db_connect.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Get form data
$name = $_POST['name'];
$description = $_POST['description'];
$privacy = $_POST['privacy'];
$created_by = $_SESSION['user_id'];  // Assuming the user's ID is stored in session

// Step 1: Insert the team into the `teams` table
$query = "INSERT INTO teams (name, description, privacy, created_by) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssi", $name, $description, $privacy, $created_by);
$stmt->execute();

// Get the ID of the newly inserted team
$team_id = $stmt->insert_id;  // The ID of the new team

// Step 2: Add the creator as a Team Leader in `team_members` table
$query2 = "INSERT INTO team_members (team_id, user_id, is_leader) VALUES (?, ?, 1)";
$stmt2 = $conn->prepare($query2);
$stmt2->bind_param("ii", $team_id, $created_by);
$stmt2->execute();

// Redirect to the teams page with success message
header("Location: teams.php?created=success");
exit();
?>
