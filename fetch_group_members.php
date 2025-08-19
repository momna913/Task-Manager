<?php
include 'db_connect.php';

$groupId = $_GET['group_id'];
$sql = "SELECT u.id, u.name, u.profile_pic,
               CASE WHEN gl.user_id IS NOT NULL THEN 'Leader' ELSE 'Member' END AS role
        FROM group_members gm
        JOIN users u ON gm.user_id = u.id
        LEFT JOIN group_leaders gl ON gl.group_id = gm.group_id AND gl.user_id = gm.user_id
        WHERE gm.group_id = ?";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $groupId);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode($members);
?>
