<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
require_once('db_connect.php');

$user_id = $_GET['id'] ?? null;
if (!$user_id) {
    die("User ID is required.");
}

$error = "";
$name = $email = $role = "";

// Fetch user data
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

$name = $user['name'];
$email = $user['email'];
$role = $user['role'];

// Update user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    if (empty($name) || empty($email) || empty($role)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $role, $user_id);
        if ($stmt->execute()) {
            $_SESSION['success'] = "User updated successfully.";
            header("Location: admin_manage_users.php");
            exit();
        } else {
            $error = "Failed to update user. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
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
    Edit User
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="form-container">
        <?php if (!empty($error)): ?>
            <div class="message error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="name">Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name); ?>" required>

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" required>

            <label for="role">Role:</label>
            <select name="role" required>
                <option value="User" <?= $role === 'User' ? 'selected' : '' ?>>User</option>
                <option value="Admin" <?= $role === 'Admin' ? 'selected' : '' ?>>Admin</option>
                <option value="Team Leader" <?= $role === 'Team Leader' ? 'selected' : '' ?>>Team Leader</option>
            </select>

            <button type="submit">Update User</button>
        </form>
    </div>
</div>

</body>
</html>
