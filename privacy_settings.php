<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch current privacy setting from the database
$stmt = $conn->prepare("SELECT privacy_setting FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($privacySetting);
$stmt->fetch();
$stmt->close();


  
// Fetch user details from the database
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $role);
$stmt->fetch();
$stmt->close();

// Determine back link based on role
$backLink = '#';
if ($role === 'Admin') {
    $backLink = 'dashboard_admin.php';
} elseif ($role === 'Team Leader') {
    $backLink = 'dashboard_leader.php';
} elseif ($role === 'User') {
    $backLink = 'dashboard_user.php';
}

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newPrivacySetting = $_POST['privacy_setting'];

    $updateStmt = $conn->prepare("UPDATE users SET privacy_setting = ? WHERE id = ?");
    $updateStmt->bind_param("si", $newPrivacySetting, $userId);

    if ($updateStmt->execute()) {
        $_SESSION['privacy_message'] = "Your privacy setting has been updated successfully!";
        $_SESSION['privacy_message_type'] = 'success';
    } else {
        $_SESSION['privacy_message'] = "Failed to update privacy setting. Please try again.";
        $_SESSION['privacy_message_type'] = 'error';
    }

    $updateStmt->close();
    header("Location: privacy_settings.php");
    exit();
}

// Show message if set
$message = $_SESSION['privacy_message'] ?? '';
$messageClass = $_SESSION['privacy_message_type'] ?? '';

unset($_SESSION['privacy_message'], $_SESSION['privacy_message_type']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Privacy Settings - Task Master</title>
    <link rel="stylesheet" href="privacy_settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="dashboard-container">
    <aside class="sidebar">
        <h2>Task Master</h2>
        <ul>
           
            <li><a href="settings.php"><i class="fas fa-cog"></i> Back to Settings</a></li>
           
        </ul>
    </aside>

    <main class="main-content">
        <h1 class="section-title">Privacy Settings</h1>
        <p class="section-subtitle">Select your team visibility level:</p>

        <?php if ($message): ?>
            <div class="alert-message <?= $messageClass ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="privacy_settings.php">
            <div class="privacy-options">
                <div class="option">
                    <input type="radio" id="public" name="privacy_setting" value="public" <?= ($privacySetting == 'public') ? 'checked' : '' ?>>
                    <label for="public">
                        <i class="fas fa-globe"></i> Public
                        <span>Team details are publicly visible</span>
                    </label>
                </div>

                <div class="option">
                    <input type="radio" id="private" name="privacy_setting" value="private" <?= ($privacySetting == 'private') ? 'checked' : '' ?>>
                    <label for="private">
                        <i class="fas fa-lock"></i> Private
                        <span>Only team leader and members can see</span>
                    </label>
                </div>

                <div class="option">
                    <input type="radio" id="friends" name="privacy_setting" value="friends_only" <?= ($privacySetting == 'friends_only') ? 'checked' : '' ?>>
                    <label for="friends">
                        <i class="fas fa-user-friends"></i> Friends Only
                        <span>Friends from other teams can view basic info</span>
                    </label>
                </div>

                <div class="option">
                    <input type="radio" id="team_only" name="privacy_setting" value="team_only" <?= ($privacySetting == 'team_only') ? 'checked' : '' ?>>
                    <label for="team_only">
                        <i class="fas fa-users-cog"></i> Team-Only
                        <span>Only team members can see detailed info</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn">Save Changes</button>
        </form>
    </main>
</div>
</body>
</html>
