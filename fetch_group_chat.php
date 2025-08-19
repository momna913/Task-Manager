<?php
// CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

session_start();
require_once 'db_connect.php';

$group_id = isset($_GET['group_id']) ? intval($_GET['group_id']) : 0;
if (!isset($_SESSION['user_id']) || $group_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT gm.*, u.name, u.profile_pic 
        FROM group_messages gm 
        JOIN users u ON gm.user_id = u.id 
        WHERE gm.group_id = ? 
        ORDER BY gm.created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $group_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $profilePic = !empty($row['profile_pic']) ? 'profile_pictures/' . $row['profile_pic'] : 'profile_pictures/default.png';
 $createdAt = strtotime($row['created_at']);
$now = strtotime('today');
$yesterday = strtotime('-1 day', $now);

if ($createdAt >= $now) {
    $datePart = "Today";
} elseif ($createdAt >= $yesterday) {
    $datePart = "Yesterday";
} else {
    $datePart = date("M j, Y", $createdAt); // e.g., Jun 14, 2025
}

$timePart = date("h:i A", $createdAt); // e.g., 03:20 PM
$formattedTime = $datePart . " at " . $timePart;


    $messages[] = [
        'user_id'    => $row['user_id'],
        'name'       => htmlspecialchars($row['name']),
        'profile_pic'=> $profilePic,
        'message'    => htmlspecialchars($row['message']),
        'created_at' => $formattedTime,
        'isMine'     => ($row['user_id'] == $user_id)
    ];
}

header('Content-Type: application/json');
echo json_encode($messages);
exit;
