<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_POST['group_id']) || !is_numeric($_POST['group_id'])) {
    echo json_encode(['error' => 'Invalid group ID']);
    exit;
}

$group_id = (int)$_POST['group_id'];
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if user is member of the group
$check_stmt = $conn->prepare("SELECT 1 FROM group_members WHERE group_id = ? AND user_id = ?");
$check_stmt->bind_param("ii", $group_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    echo json_encode(['error' => 'Access denied']);
    exit;
}

// Get group info
$stmt = $conn->prepare("SELECT name, profile_pic FROM groups WHERE id = ?");
$stmt->bind_param("i", $group_id);
$stmt->execute();
$group = $stmt->get_result()->fetch_assoc();

if (!$group) {
    echo json_encode(['error' => 'Group not found']);
    exit;
}

// Load messages from group_messages table
$msg_stmt = $conn->prepare("
    SELECT gm.message, gm.sent_at, u.name, u.profile_pic, gm.user_id
    FROM group_messages gm
    JOIN users u ON gm.user_id = u.id
    WHERE gm.group_id = ?
    ORDER BY gm.sent_at ASC
");
$msg_stmt->bind_param("i", $group_id);
$msg_stmt->execute();
$msg_result = $msg_stmt->get_result();

$messages_html = '';
while ($msg = $msg_result->fetch_assoc()) {
    $sender = htmlspecialchars($msg['name']);
    $message = htmlspecialchars($msg['message']);
    $time = date('H:i', strtotime($msg['sent_at']));
    $is_own = ($msg['user_id'] == $user_id);
    $profile_pic = htmlspecialchars($msg['profile_pic'] ?: 'default_user.png');

    // Match your frontend message div structure
    $message_class = $is_own ? 'message own' : 'message';

    $messages_html .= <<<HTML
<div class="{$message_class}">
  <img src="{$profile_pic}" alt="{$sender}">
  <div class="message-content">
    <div class="username">{$sender}</div>
    <div class="text">{$message}</div>
    <div class="time">{$time}</div>
  </div>
</div>
HTML;
}

echo json_encode([
    'name' => $group['name'],
    'profile_pic' => $group['profile_pic'],
    'messages_html' => $messages_html
]);
