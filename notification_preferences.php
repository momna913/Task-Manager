<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user preferences
$stmt = $conn->prepare("SELECT email_notifications, push_notifications, task_deadline_alerts, task_completion_alerts FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($email_notifications, $push_notifications, $task_deadline_alerts, $task_completion_alerts);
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

// Update preferences when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
    $push_notifications = isset($_POST['push_notifications']) ? 1 : 0;
    $task_deadline_alerts = isset($_POST['task_deadline_alerts']) ? 1 : 0;
    $task_completion_alerts = isset($_POST['task_completion_alerts']) ? 1 : 0;

    $updateStmt = $conn->prepare("UPDATE users SET email_notifications=?, push_notifications=?, task_deadline_alerts=?, task_completion_alerts=? WHERE id=?");
    $updateStmt->bind_param("iiiii", $email_notifications, $push_notifications, $task_deadline_alerts, $task_completion_alerts, $user_id);
    $updateStmt->execute();
    $updateStmt->close();
    
    // Redirect with success message to prevent resubmission on refresh
    header("Location: notification_preferences.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Preferences</title>
    <link rel="stylesheet" href="notification_preferences.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2>Task Master</h2>
            <ul>
                <li><a href="settings.php">Back to Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1><i class="fas fa-bell"></i> Notifications</h1>

            <?php if(isset($_GET['success'])) { echo "<p class='success'>✔ Preferences updated successfully!</p>"; } ?>
            
            <form action="notification_preferences.php" method="POST">
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="email_notifications" <?php if($email_notifications) echo "checked"; ?>> Enable Email Notifications
                    </label>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="push_notifications" <?php if($push_notifications) echo "checked"; ?>> Enable Push Notifications
                    </label>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="task_deadline_alerts" <?php if($task_deadline_alerts) echo "checked"; ?>> Task Deadline Alerts
                    </label>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="task_completion_alerts" <?php if($task_completion_alerts) echo "checked"; ?>> Task Completion Alerts
                    </label>
                </div>
                <button type="submit" class="btn">Save Preferences</button>
            </form>
        </main>
    </div>
</body>
</html>
