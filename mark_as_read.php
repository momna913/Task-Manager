<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $notif_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // mark as read
    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $notif_id, $user_id);
    $stmt->execute();

    // redirect user (if link column is set in notification)
    if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
        header("Location: " . urldecode($_GET['redirect']));
    } else {
        header("Location: notifications.php");
    }
    exit();
}
?>
