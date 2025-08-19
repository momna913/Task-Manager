<?php
include 'db_connect.php';

$sql = "SELECT u.id, u.name FROM group_leaders u
        JOIN group_leaders gl ON u.id = gl.user_id
        GROUP BY u.id";

$result = $conn->query($sql);

$leaders = [];
while ($row = $result->fetch_assoc()) {
    $leaders[] = $row;
}

echo json_encode($leaders);
?>
