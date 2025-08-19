<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// fetch all notifications (read + unread)
$sql = "SELECT id, message, is_read, created_at, link FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }
        .notification-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .notification {
            border-bottom: 1px solid #ddd;
            padding: 12px 0;
        }
        .notification.unread {
            background-color: #eef6ff;
            font-weight: bold;
        }
        .notification:last-child {
            border-bottom: none;
        }
        .notification a {
            text-decoration: none;
            color: #333;
            display: block;
        }
        .notification a:hover {
            color: #007bff;
        }
        small {
            color: gray;
        }
    </style>
</head>
<body>

<div class="notification-box">
    <h2>Your Notifications</h2>

    <?php if ($result->num_rows === 0): ?>
        <p>No notifications yet.</p>
    <?php else: ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="notification <?php echo $row['is_read'] ? '' : 'unread'; ?>">
                <a href="mark_as_read.php?id=<?php echo $row['id']; ?>&redirect=<?php echo urlencode($row['link']); ?>">
                    <div><?php echo htmlspecialchars($row['message']); ?></div>
                    <small><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></small>
                </a>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

</body>
</html>
