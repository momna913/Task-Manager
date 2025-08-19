<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
require_once('db_connect.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);
    $stmt->execute();

    $_SESSION['success'] = "User added successfully!";
    header("Location: admin_manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f4f8;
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

        .main-content {
            margin-left: 120px;
            padding: 80px 30px 30px 30px;
        }

        .form-container {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            border: 2px solid #00bcd4;
            transition: box-shadow 0.3s ease;
            margin-top:30px;
        }

        .form-container:hover {
            box-shadow: 0 0 12px rgba(0, 188, 212, 0.4);
        }

        .form-container label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .form-container input,
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .form-container button {
            background-color: #00bcd4;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #0097a7;
        }

        .message {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        .form-container input:focus,
.form-container select:focus {
    outline: none;
    border: 2px solid #00bcd4;
    box-shadow: 0 0 5px rgba(0, 188, 212, 0.5);
    transition: 0.3s ease;
}

    </style>

    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <img src="logo.webp" alt="Admin Profile" class="sidebar-img">
    <div class="sidebar-role">Admin</div>
    <a href="admin_manage_users.php"><i class="fas fa-arrow-left"></i><br>Back</a>
</div>

<!-- Header -->
<div class="header">
    Add New User
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="form-container">
        <h2>Create User Account</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="">-- Select Role --</option>
                <option value="Admin">Admin</option>
                <option value="Team Leader">Team Leader</option>
                <option value="User">User</option>
            </select>
            <button type="submit">Add User</button>
        </form>
    </div>
</div>

</body>
</html>
