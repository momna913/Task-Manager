<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

require_once('db_connect.php');
<?php
$userId = $_SESSION['id'];

// Get unread notifications count
$sqlCount = "SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0";
$stmt = $conn->prepare($sqlCount);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$countRow = $result->fetch_assoc();
$notifCount = $countRow['total'];

// Get latest notifications
$sqlNotif = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($sqlNotif);
$stmt->bind_param("i", $userId);
$stmt->execute();
$notifications = $stmt->get_result();
?>


// Fetch Stats
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$totalTasks = $conn->query("SELECT COUNT(*) FROM new_tasks")->fetch_row()[0];
$completedTasks = $conn->query("SELECT COUNT(*) FROM new_tasks WHERE status = 'Completed'")->fetch_row()[0];
$pendingTasks = $conn->query("SELECT COUNT(*) FROM new_tasks WHERE status = 'Pending'")->fetch_row()[0];

$adminName = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-title">Task Master</div>
        <img src="logo.webp" alt="Admin Profile" class="profile-pic">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
        <div class="admin-info">Admin</div>

        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin_manage_users.php"><i class="fas fa-users-cog"></i> User Management</a></li>
            <li><a href="admin_manage_tasks.php"><i class="fas fa-tasks"></i> Task Management</a></li>
          
            <li><a href="admin_tasks_progress.php"><i class="fas fa-chart-line"></i> Task Progress</a></li>
            <li><a href="admin_task_report.php"><i class="fas fa-file-alt"></i> Reports</a></li>
              <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="api_management.php"><i class="fas fa-code"></i> API Management</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Header -->
    <div class="header">
        <div class="welcome">
            <h2>Welcome, <?php echo htmlspecialchars($adminName); ?></h2>
            <span class="role">Role: Admin</span>
        </div>
        <div class="top-right">
            <a href="reminders.php" class="notification-bell" title="Reminders"><i class="fas fa-bell"></i></a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
  <div class="dashboard-cards">

  <a href="admin_manage_users.php" class="card-link">
    <div class="card users">
      <i class="fas fa-users"></i>
      <span>Total Users: <?php echo $totalUsers; ?></span>
    </div>
  </a>

  <a href="admin_manage_tasks.php" class="card-link">
    <div class="card tasks">
      <i class="fas fa-tasks"></i>
      <span>Total Tasks: <?php echo $totalTasks; ?></span>
    </div>
  </a>

<a href="admin_task_report.php?filter=completed" class="card-link">

    <div class="card completed">
      <i class="fas fa-check-circle"></i>
      <span>Completed Tasks: <?php echo $completedTasks; ?></span>
    </div>
  </a>

  <a href="admin_task_report.php?filter=pending" class="card-link">
    <div class="card pending">
      <i class="fas fa-hourglass-half"></i>
      <span>Pending Tasks: <?php echo $pendingTasks; ?></span>
    </div>
  </a>

</div>

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadNotifications() {
    $.ajax({
        url: "fetch_notifications.php",
        method: "GET",
        dataType: "json",
        success: function(data) {
            // Update count
            if (data.count > 0) {
                $("#notifCount").text(data.count);
            } else {
                $("#notifCount").text("");
            }

            // Update list
            let listHtml = "";
            if (data.list.length > 0) {
                data.list.forEach(function(notif) {
                    listHtml += `<li>
                        <a class="dropdown-item" href="notification_redirect.php?id=${notif.id}">
                            ${notif.message}
                        </a>
                    </li>`;
                });
            } else {
                listHtml = `<li><span class="dropdown-item-text">No new notifications</span></li>`;
            }
            $("#notifList").html(listHtml);
        }
    });
}

// First load
loadNotifications();

// Auto refresh every 10 seconds
setInterval(loadNotifications, 10000);
</script>

</body>

</html>
