<?php
// Include DB connection
include_once 'db_connect.php';

/**
 * Add a notification for a user.
 * 
 * @param int $user_id The ID of the user to notify
 * @param string $message The notification message
 * @param string $type (optional) Notification type e.g. 'task', 'reminder', 'comment'
 * @return bool True on success, false on failure
 */
function addNotification($user_id, $message, $type = 'general') {
    global $conn; // your DB connection variable

    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $message, $type);
    
    $result = $stmt->execute();
    $stmt->close();
    
    return $result;
}
?>
