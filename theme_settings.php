<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch current theme setting
$stmt = $conn->prepare("SELECT theme FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($themeSetting);
$stmt->fetch();
$stmt->close();


  
// Fetch user details from the database
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $role);
$stmt->fetch();
$stmt->close();

// Determine back link based on role
$backLink = '#';
if ($role === 'Admin') {
    $backLink = 'dashboard_admin.php';
} elseif ($role === 'Team Leader') {
    $backLink = 'dashboard_leader.php';
} elseif ($role === 'User') {
    $backLink = 'dashboard_user.php';
}

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newTheme = $_POST['theme'];

    $update = $conn->prepare("UPDATE users SET theme = ? WHERE id = ?");
    $update->bind_param("si", $newTheme, $userId);
    $update->execute();
    $update->close();

    $_SESSION['theme_message'] = "Theme updated successfully!";
    header("Location: theme_settings.php");
    exit();
}

$message = isset($_SESSION['theme_message']) ? $_SESSION['theme_message'] : '';
unset($_SESSION['theme_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Theme Settings - Task Master</title>
    <link rel="stylesheet" href="theme_settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Font Awesome -->
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Section -->
        <aside class="sidebar">
            <h2>Task Master</h2>
            <ul>
             
                <li><a href="settings.php"> Back to Settings</a></li>
               
            </ul>
        </aside>

        <!-- Main Content Section -->
        <main class="main-content">
            <h1>Theme Settings</h1>

            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <label>
                    <input type="radio" name="theme" value="light" <?php echo ($themeSetting == 'light') ? 'checked' : ''; ?>>
                    Light Mode
                </label><br>
                <label>
                    <input type="radio" name="theme" value="dark" <?php echo ($themeSetting == 'dark') ? 'checked' : ''; ?>>
                    Dark Mode
                </label><br>
                <label>
                    <input type="radio" name="theme" value="system" <?php echo ($themeSetting == 'system') ? 'checked' : ''; ?>>
                    System Default
                </label><br><br>

                <button type="submit" class="btn">Save Theme</button>
            </form>
        </main>
    </div>
</body>
</html>
