<?php
session_start();
include('db_connect.php');

// Access Control: Only allow Team Leaders
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Team Leader') {
    header("Location: login.html");
    exit;
}

// SQL query with correct table alias and required columns
$sql = "
SELECT 
    t.id AS task_id, 
    t.title, 
    u.name AS assigned_to_name, 
    t.priority, 
    t.status, 
    t.description,
    t.created_at,
    t.deadline
FROM new_tasks t
LEFT JOIN users u ON t.assigned_to = u.id
ORDER BY t.id ASC";

$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Status Report - Task Master</title>
    <link rel="stylesheet" href="task_report.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .info-details {
            display: none;
            position: absolute;
            background: #fff;
            border: 1px solid #ccc;
            padding: 8px;
            max-width: 300px;
            z-index: 100;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            font-size: 0.9em;
        }
        .info-icon {
            cursor: pointer;
            position: relative;
            color: #3498DB;
        }
        td {
            position: relative;
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <h2>Task Master</h2>
    <img src="logo.webp" alt="Profile Picture" class="profile-pic">
    <h3>Team Leader</h3>
    <ul>
        <li><a href="dashboard_leader.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="tasks.php"><i class="fas fa-tasks"></i> Create/Assign Tasks</a></li>
        <li><a href="manageTeam.php"><i class="fas fa-users"></i> Team Management</a></li>
        <li><a href="notification_reminders.php"><i class="fas fa-calendar-alt"></i> Deadlines & Reminders</a></li>
        <li><a href="task_report.php" class="active"><i class="fas fa-chart-line"></i> Reports</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="group_details.php"><i class="fas fa-comments"></i>Chat</a></li>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
    </ul>
</aside>

<div class="main">
    <header class="header">
        <h1>📊 Task Status Report</h1>
        <div class="header-right">
          
            <form action="logout.php" method="POST" style="display:inline;">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </header>

    <section class="container">
        <table>
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Task Name</th>
                    <th>Assigned To</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Info</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php
                            $priorityText = htmlspecialchars($row["priority"]);
                            $priorityDisplay = is_numeric($priorityText) ? str_repeat("⭐", (int)$priorityText) : $priorityText;
                            $status = htmlspecialchars($row["status"]);
                            $statusClass = "status " . str_replace(' ', '', strtolower($status));
                            $infoText = htmlspecialchars($row["description"]);

                            // Handle progress logic
                            $progress = 0;
                            $createdAt = new DateTime($row['created_at']);
                            $deadline = new DateTime($row['deadline']);
                            $now = new DateTime();

                            if (strtolower($status) === 'completed') {
                                $progress = 100;
                            } elseif ($now >= $deadline) {
                                $progress = 90; // Optional: overdue but not completed
                            } else {
                                $totalDuration = $createdAt->diff($deadline)->days;
                                $elapsed = $createdAt->diff($now)->days;

                                if ($totalDuration > 0) {
                                    $progress = min(99, round(($elapsed / $totalDuration) * 100));
                                } else {
                                    $progress = 10;
                                }
                            }

                            $infoDisplay = "<i class='fas fa-info-circle info-icon' tabindex='0' aria-describedby='info-{$row['task_id']}'></i>";
                        ?>
                        <tr>
                            <td><?= $row['task_id'] ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['assigned_to_name'] ?? 'Unassigned') ?></td>
                            <td><?= $priorityDisplay ?></td>
                            <td class="<?= $statusClass ?>"><?= $status ?></td>
                            <td>
                                <div class="progress-bar" role="progressbar" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar-fill" style="width: <?= $progress ?>%;"><?= $progress ?>%</div>
                                </div>
                            </td>
                            <td>
                                <?= $infoDisplay ?>
                                <div class="info-details" id="info-<?= $row['task_id'] ?>">
                                    <?= nl2br($infoText ?: 'No additional information.') ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No tasks found.</td></tr>
                <?php endif; ?>
                <?php $conn->close(); ?>
            </tbody>
        </table>
    </section>
</div>

<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<script>
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('active');
}

document.querySelectorAll('.info-icon').forEach(function(icon) {
    icon.addEventListener('click', function(e) {
        const infoBox = this.nextElementSibling;
        if (infoBox.style.display === 'block') {
            infoBox.style.display = 'none';
        } else {
            document.querySelectorAll('.info-details').forEach(div => div.style.display = 'none');
            infoBox.style.display = 'block';
        }
        e.stopPropagation();
    });
});

document.addEventListener('click', function() {
    document.querySelectorAll('.info-details').forEach(div => div.style.display = 'none');
});
</script>

</body>
</html>
