<?php
include 'db_connect.php';

$role = $_GET['role'] ?? '';

if (!in_array($role, ['Team Leader', 'Collaborator'])) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, profile_pic FROM users WHERE role = ?");
$stmt->bind_param("s", $role);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
?>

