<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task - Task Master</title>
    <link rel="stylesheet" href="add_task.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Task Master</h2>
        <img src="logo.webp" alt="Profile Picture">
        <h3>Team Leader</h3>
        <ul>
            <li><a href="dashboard_leader.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_task.php"><i class="fas fa-tasks"></i> Create/Assign Tasks</a></li>
            <li><a href="manageTeam.php"><i class="fas fa-users"></i> Team Management</a></li>
            <li><a href="Reminders.php"><i class="fas fa-calendar-alt"></i> Deadlines & Reminders</a></li>
            <li><a href="task_report.php"><i class="fas fa-chart-line"></i> Reports</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="task_comments.php"><i class="fas fa-comments"></i> Comments / Chat</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        </ul>
    </aside>

    <!-- Header -->
    <div class="main">
        <div class="header">
            <h1>Create Task</h1>
            <div class="header-right">
              
                <button>Logout</button>
            </div>
        </div>

        <!-- Main Content -->
   <form action="save_task.php" method="POST">
    <label for="title">Task Title:</label>
    <input type="text" id="title" name="title" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required></textarea>

    <label for="deadline">Deadline:</label>
    <input type="date" id="deadline" name="deadline" required>

    <label for="priority">Priority:</label>
    <select id="priority" name="priority" required>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
    </select>

    <label for="assigned_to[]">Assign To (Emails):</label>
<select name="assigned_to[]" id="assigned_to" multiple required>
    <?php
    include('db_connect.php');
    $query = "SELECT id, email FROM users WHERE  role = 'collaborator'";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['email']) . '</option>';
    }
    ?>
</select>
<small>Hold Ctrl (or Command ⌘ on Mac) to select multiple users</small>


    <button type="submit">Save Task</button>
</form>

    </div>
</body>
</html>
