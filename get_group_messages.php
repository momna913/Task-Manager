<?php
// Start session and include DB connection
session_start();
require_once 'db_connect.php'; // Update the path if needed

// Check if group_id is provided
if (!isset($_GET['group_id'])) {
    echo json_encode(['success' => false, 'message' => 'Group ID is missing.']);
    exit;
}

$group_id = intval($_GET['group_id']);

// Fetch messages from the database
$sql = "SELECT messages.id, messages.group_id, messages.user_id, messages.message, messages.created_at, users.name AS sender_name
        FROM messages
        INNER JOIN users ON messages.user_id = users.id
        WHERE messages.group_id = ?
        ORDER BY messages.created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $group_id);

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $messages = [];

    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'id' => $row['id'],
            'group_id' => $row['group_id'],
            'user_id' => $row['user_id'],
            'sender_name' => $row['sender_name'],
            'message' => $row['message'],
            'created_at' => $row['created_at']
        ];
    }

    echo json_encode(['success' => true, 'messages' => $messages]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to retrieve messages.']);
}

$stmt->close();
$conn->close();
?>
