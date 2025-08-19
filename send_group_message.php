<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

$group_id = $data['group_id'] ?? null;
$message  = trim($data['message'] ?? '');

if (!$group_id || $message === '') {
    echo json_encode(['success' => false, 'error' => 'Missing data']);
    exit;
}

require_once 'db_connect.php';

$user_id = $_SESSION['user_id'];

// ✅ Insert with timestamp
$stmt = $conn->prepare("INSERT INTO group_messages (group_id, user_id, message, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $group_id, $user_id, $message);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message_id' => $stmt->insert_id,
        'user_id' => $user_id,
        'group_id' => $group_id,
        'message' => $message,
        'created_at' => date("Y-m-d H:i:s")
    ]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
?>
