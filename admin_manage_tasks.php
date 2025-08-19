<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

require_once('db_connect.php');

// Delete task
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM new_tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['success'] = "Task deleted successfully.";
    header("Location: admin_manage_tasks.php");
    exit();
}

// Filters
$status_filter = $_GET['status_filter'] ?? '';
$priority_filter = $_GET['priority_filter'] ?? '';

$query = "SELECT new_tasks.*, 
                 assigned_user.name AS assigned_user,
                 assigned_by_user.name AS assigned_by_user
          FROM new_tasks
          LEFT JOIN users AS assigned_user ON new_tasks.assigned_to = assigned_user.id
          LEFT JOIN users AS assigned_by_user ON new_tasks.assigned_by = assigned_by_user.id
          WHERE 1=1";

$params = [];
$types = '';

if (!empty($status_filter)) {
    $query .= " AND new_tasks.status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if (!empty($priority_filter)) {
    $query .= " AND new_tasks.priority = ?";
    $params[] = $priority_filter;
    $types .= 's';
}

$query .= " ORDER BY new_tasks.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tasks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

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
            border-right: 1px solid #34495e;
        }

        .sidebar-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #00bcd4;
            margin-bottom: 8px;
        }

        .sidebar-role {
            color: #00bcd4;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .sidebar a {
            color: #00bcd4;
            text-decoration: none;
            font-size: 14px;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            transition: background 0.3s ease;
            width: 100%;
        }

        .sidebar a:hover {
            background-color: #34495e;
        }

        .header {
            position: fixed;
            top: 0;
            left: 120px;
            right: 0;
            height: 60px;
            background-color: #1a2637;
            color: #00bcd4;
            display: flex;
            align-items: center;
            padding-left: 30px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 2px solid #00bcd4;
            z-index: 1000;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #eaf6fb;
            border-bottom: 2px solid #b3d9ea;
            padding: 12px 30px;
            margin: 0;
            position: fixed;
            top: 60px;
            left: 120px;
            right: 0;
            z-index: 999;
            color: #2c3e50;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .filter-group form {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .filter-group label {
            font-weight: 500;
            color: #34495e;
        }

        .filter-group select {
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #ffffff;
            font-size: 14px;
        }

        .status-btn {
            background-color: #00bcd4;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .status-btn:hover {
            background-color: #019ab6;
        }

        .add-btn {
            background-color: #3498db;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .add-btn:hover {
            background-color: #2c80b4;
        }

        .main-content {
            margin-left: 160px;
            padding: 140px 30px 30px 30px;
        }

      .success {
    background-color: #d4edda;
    color: #155724;
    padding: 12px;
    margin-bottom: 20px;
    border-left: 5px solid #28a745;
    border-radius: 6px;
    transition: opacity 0.5s ease;
}


        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px #ccc;
        }

        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
           background-color: #1f2d3d;
            color: white;
        }

        table tr:hover {
            background-color: #f0f8ff;
        }

        td a {
            color: #2980b9;
            margin-right: 10px;
            text-decoration: none;
        }

        td a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <img src="logo.webp" alt="Admin Profile" class="sidebar-img">
    <div class="sidebar-role">Admin</div>
    <a href="dashboard_admin.php"><i class="fas fa-arrow-left"></i><br>Back to Home</a>
</div>

<div class="header">Manage Tasks</div>

<div class="toolbar">
    <div class="filter-group">
        <form method="GET">
            <label for="status_filter">Status:</label>
            <select name="status_filter" id="status_filter">
                <option value="">Search by Status</option>
                <option value="Pending" <?= $status_filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="In Progress" <?= $status_filter === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="Completed" <?= $status_filter === 'Completed' ? 'selected' : '' ?>>Completed</option>
            </select>

            <label for="priority_filter">Priority:</label>
            <select name="priority_filter" id="priority_filter">
                <option value="">Search by priority</option>
                <option value="High" <?= $priority_filter === 'High' ? 'selected' : '' ?>>High</option>
                <option value="Medium" <?= $priority_filter === 'Medium' ? 'selected' : '' ?>>Medium</option>
                <option value="Low" <?= $priority_filter === 'Low' ? 'selected' : '' ?>>Low</option>
            </select>

            <button type="submit" class="status-btn">Apply Filters</button>
        </form>
    </div>
    <a href="admin_add_task.php" class="add-btn">+ Create Task</a>
</div>

<div class="main-content">
    <?php if (isset($_SESSION['success'])): ?>
      <div class="success" id="successMessage"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>

    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Assigned To</th>
                <th>Assigned By</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['assigned_user']) ?></td>
                    <td><?= htmlspecialchars($row['assigned_by_user']) ?></td>
                    <td><?= htmlspecialchars($row['deadline']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td><?= htmlspecialchars($row['priority']) ?></td>
                    <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="admin_edit_task.php?id=<?= $row['id'] ?>">Edit</a>
                       <a href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this task?')">Delete</a>

                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No tasks found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

    </div> <!-- End of .main-content -->

 <script>
    setTimeout(function () {
        const msg = document.getElementById('successMessage');
        if (msg) {
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }
    }, 3000);
</script>


</body>
</html>

</body>

</html>
