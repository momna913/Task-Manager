<?php
session_start();
include 'db_connect.php';

if (!isset($_GET['group_id'])) {
    http_response_code(400);
    exit;
}

$groupId = $_GET['group_id'];

// Group info
$stmt1 = $conn->prepare("SELECT name, profile_pic FROM groups WHERE id = ?");
$stmt1->bind_param("i", $groupId);
$stmt1->execute();
$groupResult = $stmt1->get_result()->fetch_assoc();

// Group members
$stmt2 = $conn->prepare("SELECT u.id, u.name FROM group_members gm JOIN users u ON gm.user_id = u.id WHERE gm.group_id = ?");
$stmt2->bind_param("i", $groupId);
$stmt2->execute();
$membersResult = $stmt2->get_result();

$members = [];
while ($row = $membersResult->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode([
    "group" => $groupResult,
    "members" => $members
]);
