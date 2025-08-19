<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

// Fetch current email
$stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($current_email);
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
// Handle email update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_email = trim($_POST['new_email']);

    if (filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $updateStmt = $conn->prepare("UPDATE users SET email=? WHERE id=?");
        $updateStmt->bind_param("si", $new_email, $user_id);
        if ($updateStmt->execute()) {
            $success_message = "Email updated successfully!";
            $current_email = $new_email;
        } else {
            $error_message = "Error updating email. Try again!";
        }
        $updateStmt->close();
    } else {
        $error_message = "Invalid email format!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Email</title>
    <link rel="stylesheet" href="edit_email.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2>Task Master</h2>
            <ul>
                <li><a href="settings.php">Back to Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1>Change Email</h1>

            <?php if ($success_message) echo "<p class='success'>$success_message</p>"; ?>
            <?php if ($error_message) echo "<p class='error'>$error_message</p>"; ?>

            <form action="edit_email.php" method="POST">
                <div class="form-group">
                    <label for="current_email">Current Email:</label>
                    <input type="email" id="current_email" value="<?php echo htmlspecialchars($current_email); ?>" disabled>
                </div>
                <div class="form-group">
                    <label for="new_email">New Email:</label>
                    <input type="email" id="new_email" name="new_email" required>
                </div>
                <button type="submit" class="btn">Update Email</button>
            </form>
        </main>
    </div>
</body>
</html>
