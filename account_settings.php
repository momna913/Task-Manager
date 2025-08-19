<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

  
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

// If session has updated profile picture, use it
if (isset($_SESSION['profile_pic']) && !empty($_SESSION['profile_pic'])) {
    $profilePic = $_SESSION['profile_pic'];
}

$profilePicPath = !empty($profilePic) ? "profile_pictures/" . $profilePic : "profile_pictures/default.png";

// If session has updated name, use it
if (isset($_SESSION['name']) && !empty($_SESSION['name'])) {
    $name = $_SESSION['name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Account Settings - Task Master</title>
  <link rel="stylesheet" href="account_settings.css" />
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
      <h1>Account Settings</h1>
      <div class="profile-section">
        <img src="<?php echo $profilePicPath; ?>" alt="Profile Picture" class="profile-pic">
        <h2><?php echo htmlspecialchars($name); ?></h2>
      </div>
      <div class="settings-options">
        <a href="change_password.php" class="btn">Change Password</a>
        <a href="edit_email.php" class="btn">Update Email</a>
        <a href="update_profile_picture.php" class="btn">Update Profile Picture</a>
        <a href="two_factor_auth.php" class="btn">Two-Factor Authentication</a>
      </div>
    </main>
  </div>
</body>
</html>
