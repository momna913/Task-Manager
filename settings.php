<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $role);
$stmt->fetch();
$stmt->close();

// Determine dashboard link based on role
$dashboardLink = "#";
if ($role === 'Admin') {
    $dashboardLink = "dashboard_admin.php";
} elseif ($role === 'Team Leader') {
    $dashboardLink = "dashboard_leader.php";
} elseif ($role === 'User') {
    $dashboardLink = "dashboard_user.php";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Settings - Task Master</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      background-color: #f4f6f8;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 120px;
      height: 100vh;
      background-color: #1f2d3d;
      color: #ecf0f1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 20px;
    }

    .sidebar img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #00bcd4;
      margin-bottom: 10px;
    }

    .sidebar-role {
      color: #00bcd4;
      font-size: 14px;
      text-align: center;
      margin-bottom: 20px;
    }

    .sidebar a {
      color: #00bcd4;
      text-decoration: none;
      font-size: 14px;
      text-align: center;
      padding: 10px 0;
      border-radius: 6px;
      transition: background 0.3s ease;
      width: 100%;
    }

    .sidebar a:hover {
      background-color: #34495e;
    }

    /* Header */
    .header {
      position: fixed;
      top: 0;
      left: 120px;
      right: 0;
      height: 60px;
      background-color: #1a2637;
      color: #00bcd4;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 30px;
      font-size: 20px;
      font-weight: bold;
      border-bottom: 2px solid #00bcd4;
    }

   
    /* Main Content */
    .main-content {
      margin-left: 120px;
      margin-top: 60px;
      padding: 40px;
    }

    .settings-links ul {
      list-style: none;
      padding: 0;
    }

    .settings-links ul li {
      margin: 20px 0;
    }

    .settings-links ul li a {
      color: #2c3e50;
      text-decoration: none;
      font-size: 18px;
      display: flex;
      align-items: center;
    }

    .settings-links ul li a i {
      margin-right: 12px;
      font-size: 20px;
      color: #3498db;
    }

    .settings-links ul li a:hover {
      text-decoration: underline;
    }
    .settings-links ul li a:hover {
  background-color: #ecf0f1;
  color: #007acc;
  text-decoration: none;
  padding-left: 8px;
  border-radius: 6px;
  transition: all 0.3s ease;
}


    @media (max-width: 768px) {
      .sidebar {
        width: 100px;
      }
      .main-content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <img src="logo.webp" alt="Profile Picture">
  <div class="sidebar-role"><?php echo htmlspecialchars($role); ?></div>
<a href="dashboard_user.php"><i class="fas fa-arrow-left"></i><br>Home</a>

</div>

<!-- Header -->
<div class="header">
  <span><i class="fas fa-cog"></i> Settings</span>

   
  </form>
</div>

<!-- Main -->
<main class="main-content">
  <div class="settings-links">
    <ul>
      <li><a href="account_settings.php"><i class="fas fa-user-cog"></i> Account Settings</a></li>
      <li><a href="notification_preferences.php"><i class="fas fa-bell"></i> Notification Preferences</a></li>
      <li><a href="privacy_settings.php"><i class="fas fa-lock"></i> Privacy Settings</a></li>
      <li><a href="theme_settings.php"><i class="fas fa-palette"></i> Theme Settings</a></li>
      <li><a href="logout.php"><i class="fas fa-user-slash"></i> Logout or Deactivate Account</a></li>
    </ul>
  </div>
</main>

</body>
</html>
