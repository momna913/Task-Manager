<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
require_once('db_connect.php');

// Handle user delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: admin_manage_users.php");
    exit();
}

// Fetch users
$search = $_GET['search'] ?? '';
if ($search !== '') {
    $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE name LIKE ? OR email LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT id, name, email, role FROM users");
}
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
 if (isset($_SESSION['success'])): ?>
    <div style="background-color: #d4edda; color: #155724; padding: 10px 20px; margin-bottom: 20px; border-left: 6px solid #28a745; border-radius: 5px;">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f4f8;
        }

        /* Compact Sidebar */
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

        .main-content {
            margin-left: 120px;
            padding: 80px 30px 30px 30px;
        }

        .search-form {
            margin-bottom: 20px;
        }

        .search-form input {
            padding: 8px;
            width: 220px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .search-form button {
            padding: 8px 14px;
            background-color: #00bcd4;
            color: white;
            border: none;
            border-radius: 8px;
            margin-left: 8px;
            cursor: pointer;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            overflow: hidden;
        }

        .user-table th,
        .user-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .user-table th {
            background-color: #1f2d3d;
            color: #fff;
        }

        .delete-btn {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }
        .edit-btn{
  color:rgb(7, 59, 170);
            text-decoration: none;
            font-weight: bold;
        }
        .top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 10px;
    flex-wrap: wrap;
}

.search-form {
    display: flex;
    gap: 8px;
}

.search-form input {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    width: 220px;
}

.search-form button {
    padding: 8px 14px;
    background-color: #00bcd4;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.search-form button:hover {
    background-color: #0097a7;
}

.add-btn {
    background-color: #3498db;
    color: #fff;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.add-btn:hover {
    background-color: #217dbb;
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
    Manage Users
</div>

<!-- Main Content -->
<div class="main-content">
   <div class="top-bar">
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
    <a href="admin_add_user.php" class="add-btn">+ Add New User</a>
</div>



    <table class="user-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) === 0): ?>
                <tr><td colspan="5">No users found.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id']; ?></td>
                        <td><?= htmlspecialchars($user['name']); ?></td>
                        <td><?= htmlspecialchars($user['email']); ?></td>
                        <td><?= $user['role']; ?></td>
                        <td>
    <a href="admin_edit_user.php?id=<?= $user['id']; ?>" style="color: #2980b9; margin-right: 10px;"class="edit-btn">Edit</a>
    <a href="?delete_id=<?= $user['id']; ?>" onclick="return confirm('Are you sure?');" class="delete-btn">Delete</a>
</td>

                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
