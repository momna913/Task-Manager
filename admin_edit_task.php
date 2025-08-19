<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

require_once('db_connect.php');

// Get filter from URL
$filter = $_GET['filter'] ?? 'all';

// Build query with filter
$query = "SELECT t.id, t.title, t.status, t.description, 
                 u1.name AS assigned_to, u2.name AS assigned_by
          FROM new_tasks t
          LEFT JOIN users u1 ON t.assigned_to = u1.id
          LEFT JOIN users u2 ON t.assigned_by = u2.id";

if ($filter === 'completed') {
    $query .= " WHERE t.status = 'Completed'";
} elseif ($filter === 'pending') {
    $query .= " WHERE t.status = 'Pending'";
}

$result = $conn->query($query);
$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Task Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            margin: 0;
            display: flex;
            min-height: 100vh;
            background-color: #f4f7fa;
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
        }

        .main {
            margin-left: 120px;
            padding: 100px 30px 30px 30px;
        }

        .table-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: top;
        }

        th {
            background-color: #3498db;
            color: #fff;
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .completed {
            background-color: #2ecc71;
            color: white;
        }

        .in-progress {
            background-color: #f39c12;
            color: white;
        }

        .pending {
            background-color: #e74c3c;
            color: white;
        }

        .info-icon {
            cursor: pointer;
            font-size: 18px;
            color: #3498db;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 60%;
            max-width: 600px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .modal-content {
                width: 90%;
            }
        }
    </style>
</head>
<body>
<!-- Sidebar -->
<div class="sidebar">
    <img src="logo.webp" alt="Admin Profile" class="sidebar-img">
    <div class="sidebar-role">Admin</div>
    <a href="dashboard_admin.php"><i class="fas fa-arrow-left"></i><br>Back to Home</a>
</div>

<!-- Header -->
<div class="header">
    Task Report
</div>

<!-- Main Content -->
<div class="main">
    <h3>
        <?php
            if ($filter === 'completed') echo "Showing: Completed Tasks";
            elseif ($filter === 'pending') echo "Showing: Pending Tasks";
            else echo "Showing: All Tasks";
        ?>
    </h3>

    <div class="table-container">
        <?php if (empty($tasks)) : ?>
            <p style="padding: 20px;">No tasks available.</p>
        <?php else : ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                        <th>Assigned By</th>
                        <th>Info</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= $task['id'] ?></td>
                            <td><?= htmlspecialchars($task['title']) ?></td>
                            <td><?= $task['assigned_to'] ?? 'Unassigned' ?></td>
                            <td>
                                <?php
                                    $status = strtolower($task['status']);
                                    $badgeClass = '';
                                    if ($status === 'completed') $badgeClass = 'completed';
                                    elseif ($status === 'in progress') $badgeClass = 'in-progress';
                                    elseif ($status === 'pending') $badgeClass = 'pending';
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $task['status'] ?></span>
                            </td>
                            <td><?= $task['assigned_by'] ?? 'Unknown' ?></td>
                            <td><span class="info-icon" onclick="showModal(`<?= htmlspecialchars(addslashes($task['description'])) ?>`)">ℹ️</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- Modal -->
<div id="infoModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <p id="modalText"></p>
    </div>
</div>

<script>
    function showModal(description) {
        document.getElementById("modalText").innerText = description;
        document.getElementById("infoModal").style.display = "block";
    }

    function closeModal() {
        document.getElementById("infoModal").style.display = "none";
    }

    window.onclick = function(event) {
        let modal = document.getElementById("infoModal");
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
</body>
</html>
