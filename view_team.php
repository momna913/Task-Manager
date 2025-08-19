<?php
session_start();
include 'db_connect.php';

if (!isset($_GET['team_id'])) {
    echo "Team not found.";
    exit;
}

$team_id = $_GET['team_id'];

// Get team info
$team_stmt = $conn->prepare("SELECT name, description FROM teams WHERE id = ?");
$team_stmt->bind_param("i", $team_id);
$team_stmt->execute();
$team_result = $team_stmt->get_result();
$team = $team_result->fetch_assoc();

// Get members
$member_stmt = $conn->prepare("SELECT u.name, u.email, tm.role 
                               FROM team_members tm 
                               JOIN users u ON tm.user_id = u.id 
                               WHERE tm.team_id = ?");
$member_stmt->bind_param("i", $team_id);
$member_stmt->execute();
$members_result = $member_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Team</title>
    <style>
        .team-card { margin-bottom: 20px; }
        .member-list { border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="team-card">
        <h2><?= htmlspecialchars($team['name']) ?></h2>
        <p><?= htmlspecialchars($team['description']) ?></p>
    </div>

    <h3>Team Members</h3>
    <div class="member-list">
        <?php while ($member = $members_result->fetch_assoc()): ?>
            <p>
                <?= htmlspecialchars($member['name']) ?> (<?= htmlspecialchars($member['role']) ?>)
                <br>
                <small><?= htmlspecialchars($member['email']) ?></small>
            </p>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
