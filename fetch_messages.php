<?php
session_start();
include 'db_connect.php';

if (!isset($_GET['group_id'])) {
    echo json_encode([]);
    exit;
}

$group_id = intval($_GET['group_id']);
$stmt = $conn->prepare("
    SELECT gm.*, u.name AS sender_name, u.profile_pic 
    FROM group_message gm 
    JOIN users u ON gm.sender_id = u.id 
    WHERE gm.group_id = ?
    ORDER BY gm.created_at ASC
");
$stmt->bind_param("i", $group_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);
?>
