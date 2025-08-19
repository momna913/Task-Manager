<?php
header('Content-Type: application/json');
include 'db_connect.php';  // Adjust path to your DB connection file

// Only load users with role = 'Collaborator' and status = 'active'
$sql = "SELECT id, name, email, profile_pic FROM users WHERE role = 'Collaborator' AND status = 'active'";
$result = $conn->query($sql);

$users = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $profile_pic = !empty($row['profile_pic']) ? 'profile_pictures/' . $row['profile_pic'] : 'profile_pictures/default.png';

        $users[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['email'],
            'profile_pic' => $profile_pic
        ];
    }
}

echo json_encode($users);
?>
