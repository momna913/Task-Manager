<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$message = ""; // Message variable for showing feedback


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
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $message = "<div class='message error'>New password and confirm password do not match!</div>";
    } else {
        // Fetch current password from database
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->bind_result($storedPassword);
        $stmt->fetch();
        $stmt->close();

        if (password_verify($currentPassword, $storedPassword)) {
            // Hash new password and update in the database
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updateStmt->bind_param("si", $newPasswordHash, $userId);
            $updateStmt->execute();
            $updateStmt->close();

            $message = "<div class='message success'>Password changed successfully!</div>";
        } else {
            $message = "<div class='message error'>Incorrect current password!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change Password - Task Master</title>
  <link rel="stylesheet" href="change_password.css">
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
      <h1>Change Password</h1>

      <!-- ✅ Display Message Here -->
      <?php echo $message; ?>

      <form action="change_password.php" method="POST">
        <div class="form-group">
          <label for="current_password">Current Password:</label>
          <input type="password" id="current_password" name="current_password" required>
        </div>
        <div class="form-group">
          <label for="new_password">New Password:</label>
          <input type="password" id="new_password" name="new_password" required>
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm New Password:</label>
          <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn">Change Password</button>
      </form>
    </main>
  </div>
</body>
</html>
