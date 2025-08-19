<?php
include 'db.php';
session_start();

$userId = $_SESSION['id'];

// Unread count
$sqlCount = "SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0";
$stmt = $conn->prepare($sqlCount);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$countRow = $result->fetch_assoc();
$notifCount = $countRow['total'];

// Latest 5 notifications
$sqlNotif = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($sqlNotif);
$stmt->bind_param("i", $userId);
$stmt->execute();
$notifications = $stmt->get_result();

$data = [
    "count" => $notifCount,
    "list" => []
];

while($row = $notifications->fetch_assoc()) {
    $data["list"][] = [
        "id" => $row['id'],
        "message" => $row['message']
    ];
}

echo json_encode($data);
?>
