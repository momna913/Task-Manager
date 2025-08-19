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
$stmt = $conn->prepare("SELECT name, email, role, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $role, $profilePic);
$stmt->fetch();
$stmt->close();

// Determine profile picture
$profilePicPath = !empty($profilePic) ? "profile_pictures/" . $profilePic : "profile_pictures/default.png";
if (isset($_SESSION['profile_pic'])) {
    $profilePicPath = "profile_pictures/" . $_SESSION['profile_pic'];
}

// Determine dashboard page based on role
$dashboardPage = match (strtolower($role)) {
    'admin' => 'dashboard_admin.php',
    'team leader' => 'dashboard_leader.php',
    'user' => 'dashboard_user.php',
    default => 'dashboard_user.php'
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
  <title>Task Master - Profile</title>
  <link rel="stylesheet" href="profile.css" />
  <style>
    .sidebar {
      width: 120px;
      height: 100vh;
      background-color: #1f2d3d;
      color: #ecf0f1;
      padding-top: 20px;
      position: fixed;
      left: 0;
      top: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .sidebar h2 {
      font-size: 16px;
      margin-bottom: 20px;
      color: #00bcd4;
    }

    .sidebar img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #00bcd4;
      margin-bottom: 10px;
    }

    .sidebar .role {
      font-size: 13px;
      color: #ccc;
      margin-bottom: 20px;
      text-align: center;
    }

    .sidebar a {
      color: #00bcd4;
      text-decoration: none;
      font-size: 14px;
      padding: 8px 10px;
      border-radius: 5px;
      display: block;
      text-align: center;
      transition: background 0.3s ease;
    }

    .sidebar a:hover {
      background-color: #34495e;
    }

    .main-content {
      margin-left: 140px;
      padding: 30px;
    }

    .profile-header {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .profile-header img.profile-pic {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 3px solid #3498db;
    }

    .profile-details {
      margin-top: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table, th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: left;
    }

    th {
      background-color: #3498db;
      color: white;
    }

    .btn {
      margin-right: 10px;
      background-color: #3498db;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn:hover {
      background-color: #2980b9;
    }

    .btn-danger {
      background-color: #e74c3c;
    }

    .btn-danger:hover {
      background-color: #c0392b;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
     
  <img src="logo.webp" alt="Admin Profile" class="sidebar-img">
      <div class="role"><?php echo htmlspecialchars($role); ?></div>
      <a href="<?php echo $dashboardPage; ?>"><i class="fas fa-home"></i><br>Home</a>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="profile-header">
        <img src="<?php echo $profilePicPath; ?>" alt="Profile Picture" class="profile-pic" />
        <h1>Profile</h1>
      </div>

      <div class="profile-details">
        <div class="profile-info">
          <h2>User Information</h2>
          <table>
            <tr><th>Field</th><th>Details</th></tr>
            <tr><td><strong>Name</strong></td><td><?php echo htmlspecialchars($name); ?></td></tr>
            <tr><td><strong>Email</strong></td><td><?php echo htmlspecialchars($email); ?></td></tr>
            <tr><td><strong>Role</strong></td><td><?php echo htmlspecialchars($role); ?></td></tr>
          </table>
        </div>

        <div class="profile-actions" style="margin-top: 20px;">
          <button class="btn" onclick="window.location.href='account_settings.php'">Edit Profile</button>
          <button class="btn btn-danger" onclick="window.location.href='change_password.php'">Change Password</button>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
