<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>API Management</title>
    <link rel="stylesheet" href="dashboard_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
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

        .profile-pic {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #00bcd4;
            margin-bottom: 8px;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .admin-info {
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

        .sidebar ul {
            list-style-type: none;
            padding: 0;
            width: 100%;
        }

        .sidebar ul li {
            width: 100%;
            text-align: center;
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #00bcd4;
            text-decoration: none;
            font-size: 13px;
            padding: 12px 0;
            transition: all 0.3s ease;
        }

        .sidebar ul li a:hover {
            background-color: #2c3e50;
            color: #ffffff;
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
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 2px solid #00bcd4;
            z-index: 100;
        }

        .welcome h2 {
            margin: 0;
            font-size: 22px;
        }

        .role {
            font-size: 14px;
            color: #ecf0f1;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        /* API Section */
        .api-section {
            margin-left: 140px;
            padding: 100px 40px 40px;
        }

        .api-box {
            background-color: #f5f5f5;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #3498db;
            border-radius: 8px;
        }

        .api-box h3 {
            margin-top: 0;
        }

        .api-box button {
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .api-box button:hover {
            background-color: #2980b9;
        }

        .test-result {
            margin-top: 10px;
            padding: 10px;
            background-color: #eef;
            border: 1px solid #ccd;
            border-radius: 5px;
            font-family: monospace;
            white-space: pre-wrap;
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
   
    <img src="logo.webp" alt="Admin Profile" class="profile-pic">
    <div class="admin-info">Admin</div>

    <ul>
 <a href="dashboard_admin.php"><i class="fas fa-arrow-left"></i><br>Back</a>
       
    </ul>
</div>

<!-- Header -->
<div class="header">
    <div class="welcome">
        <h2>API Management</h2>
        <span class="role">Role: Admin</span>
    </div>
    <div class="top-right">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<!-- Main Section -->
<div class="api-section">
    <!-- GET Tasks API -->
    <div class="api-box">
        <h3>GET /api/get_tasks.php</h3>
        <p><strong>Description:</strong> Returns a list of all tasks. You can filter using <code>?status=Completed</code> or <code>?status=Pending</code>.</p>
        <button onclick="testAPI('api/get_tasks.php', 'result-get_tasks')">Test API</button>
        <div id="result-get_tasks" class="test-result"></div>
    </div>

    <!-- More APIs can be added similarly -->
</div>

<script>
function testAPI(endpoint, resultId) {
    fetch(endpoint)
        .then(res => {
            if (!res.ok) throw new Error("HTTP error " + res.status);
            return res.json();
        })
        .then(data => {
            document.getElementById(resultId).innerText = JSON.stringify(data, null, 2);
        })
        .catch(err => {
            document.getElementById(resultId).innerText = "Error: " + err;
        });
}
</script>

</body>
</html>
