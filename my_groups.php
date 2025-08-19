<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT g.id, g.name, g.profile_pic 
        FROM groups g
        JOIN group_members gm ON g.id = gm.group_id
        WHERE gm.user_id = $user_id";

$result = $conn->query($sql);

$groups = [];
while($row = $result->fetch_assoc()){
    $groups[] = $row;
}

echo json_encode($groups);
?>
