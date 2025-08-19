<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user role from DB
$stmt_role = $conn->prepare("SELECT role, name FROM users WHERE id = ?");
$stmt_role->bind_param("i", $user_id);
$stmt_role->execute();
$result_role = $stmt_role->get_result();

if ($result_role->num_rows === 0) {
    header("Location: logout.php");
    exit();
}

$user = $result_role->fetch_assoc();
$user_role = $user['role'];
$user_name = $user['name'];

// Role check: Only allow 'Team Leader'
if ($user_role !== 'Team Leader') {
    header("Location: dashboard_user.php");
    exit();
}

// ✅ Include rejection_reason in the query
$stmt = $conn->prepare("SELECT t.id, t.title, t.description, t.deadline, t.status, t.priority, t.rejection_reason, u.name AS assigned_to 
                        FROM new_tasks t 
                        LEFT JOIN users u ON t.assigned_to = u.id
                        WHERE t.created_by = ? ORDER BY t.deadline ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$stmt_role->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Tasks - Task Master</title>
    <link rel="stylesheet" href="tasks.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body>
    <div class="dashboard-container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Task Master</h2>
            <img src="logo.webp" alt="Profile Picture" />
            <h3><?php echo htmlspecialchars($user_role); ?></h3>
            <ul>
                <li><a href="dashboard_leader.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="tasks.php"><i class="fas fa-tasks"></i> Create/Assign Tasks</a></li>
                <li><a href="manageTeam.php"><i class="fas fa-users"></i> Team Management</a></li>
                <li><a href="notification_reminders.php"><i class="fas fa-calendar-alt"></i> Deadlines & Reminders</a></li>
                <li><a href="task_report.php"><i class="fas fa-chart-line"></i> Reports</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="group_details.php"><i class="fas fa-comments"></i> Chat</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </aside>

        <!-- Header and Main Content -->
        <div class="main">
            <div class="header">
                <h1>My Tasks</h1>
                <div class="header-right">
                  
                    <form action="logout.php" method="post" style="display:inline;">
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>

            <div class="main-content">

                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div id="success-banner" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                        ✅ Task added successfully!
                    </div>
                <?php endif; ?>

                <a href="add_task.php" class="add-task-btn">➕ Add New Task</a>

                <table border="1" cellpadding="10" id="tasksTable">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Assigned To</th>
                        <th>Actions</th>
                    </tr>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo htmlspecialchars($row['deadline']); ?></td>

                        <!-- ✅ Show rejection reason if status is Rejected -->
                        <td>
                            <?php echo htmlspecialchars($row['status']); ?>
                            <?php if ($row['status'] === 'Rejected' && !empty($row['rejection_reason'])): ?>
                                <br><span style="color: red;"><strong>Reason:</strong> <?php echo htmlspecialchars($row['rejection_reason']); ?></span>
                            <?php endif; ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['priority']); ?></td>
                        <td><?php echo htmlspecialchars($row['assigned_to']); ?></td>
                        <td>
                            <a href="edit_task.php?id=<?php echo $row['id']; ?>">✏️ Edit</a> | 
                            <a href="delete_task.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this task?');">🗑️ Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>

            </div>
        </div>

    </div>

    <script>
        setTimeout(() => {
            const banner = document.getElementById('success-banner');
            if (banner) {
                banner.style.display = 'none';
            }
        }, 4000);
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
