<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
require_once('db_connect.php');

// Task counts
$totalTasks = $conn->query("SELECT COUNT(*) as count FROM new_tasks")->fetch_assoc()['count'];
$completed = $conn->query("SELECT COUNT(*) as count FROM new_tasks WHERE status = 'Completed'")->fetch_assoc()['count'];
$inProgress = $conn->query("SELECT COUNT(*) as count FROM new_tasks WHERE status = 'In Progress'")->fetch_assoc()['count'];
$pending = $conn->query("SELECT COUNT(*) as count FROM new_tasks WHERE status = 'Pending'")->fetch_assoc()['count'];

// Tasks per user
$userTasks = $conn->query("SELECT users.name, COUNT(new_tasks.id) as count FROM users JOIN new_tasks ON users.id = new_tasks.assigned_to GROUP BY users.id");
$users = [];
$taskCounts = [];
while ($row = $userTasks->fetch_assoc()) {
    $users[] = $row['name'];
    $taskCounts[] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Progress</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    overflow-x: hidden;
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


        /* Compact Header */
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
/* Main Content */
.main {
   
            padding: 80px 30px 30px 30px;
    margin-left: 120px;
   
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
}

/* Card Grid */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 15px;
    width: 100%;
    max-width: 1000px;
}

.progress-card {
    background: #fff;
    border-radius: 10px;
    padding: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    text-align: center;
    transition: transform 0.2s;
}

.progress-card:hover {
    transform: translateY(-3px);
}

.progress-card h4 {
    font-size: 14px;
    margin: 8px 0 4px;
}

.progress-card p {
    font-size: 18px;
    font-weight: bold;
}

.completed { border-left: 5px solid #2ecc71; }
.in-progress { border-left: 5px solid #f39c12; }
.pending { border-left: 5px solid #e74c3c; }
.total { border-left: 5px solid #3498db; }

/* Charts */
.chart-section {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
    width: 100%;
    max-width: 1000px;
}

.chart-box {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    width: 400px;
    height: 400px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.chart-box h4 {
    font-size: 16px;
    margin-bottom: 10px;
    text-align: center;
}

canvas {
    width: 250px !important;
    height: 250px !important;
}

/* Zoom out a bit on smaller height screens */
@media (max-height: 720px) {
    body {
        zoom: 90%;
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
    Progress
</div>
  
    <div class="main">
        <div class="card-grid">
            <div class="progress-card total">
                <i class="fas fa-tasks fa-lg"></i>
                <h4>Total Tasks</h4>
                <p><?= $totalTasks ?></p>
            </div>
            <div class="progress-card completed">
                <i class="fas fa-check-circle fa-lg"></i>
                <h4>Completed</h4>
                <p><?= $completed ?></p>
            </div>
            <div class="progress-card in-progress">
                <i class="fas fa-spinner fa-lg"></i>
                <h4>In Progress</h4>
                <p><?= $inProgress ?></p>
            </div>
            <div class="progress-card pending">
                <i class="fas fa-clock fa-lg"></i>
                <h4>Pending</h4>
                <p><?= $pending ?></p>
            </div>
        </div>

        <div class="chart-section">
            <div class="chart-box">
                <h4>Task Completion Overview</h4>
                <canvas id="donutChart"></canvas>
            </div>
            <div class="chart-box">
                <h4>Tasks Assigned Per User</h4>
                <canvas id="barChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        const donutCtx = document.getElementById('donutChart');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Pending'],
                datasets: [{
                    data: [<?= $completed ?>, <?= $inProgress ?>, <?= $pending ?>],
                    backgroundColor: ['#2ecc71', '#f39c12', '#e74c3c'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { enabled: true }
                }
            }
        });

        const barCtx = document.getElementById('barChart');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($users) ?>,
                datasets: [{
                    label: 'Tasks',
                    data: <?= json_encode($taskCounts) ?>,
                    backgroundColor: '#3498db'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
